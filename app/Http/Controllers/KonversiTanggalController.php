<?php

namespace App\Http\Controllers;

use App\Models\KonversiTanggal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KonversiTanggalController extends Controller
{
    /**
     * Peta nama bulan hijriah → angka (1-12).
     * Dipakai untuk generate tanggal_h otomatis.
     */
    private const BULAN_MAP = [
        'Muharram'      => 1,
        'Safar'         => 2,
        'Rabiul Awal'   => 3,
        'Rabiul Akhir'  => 4,
        'Jumadil Awal'  => 5,
        'Jumadil Akhir' => 6,
        'Rajab'         => 7,
        "Sya'ban"       => 8,
        'Ramadhan'      => 9,
        'Syawal'        => 10,
        "Dzulqa'dah"    => 11,
        'Dzulhijjah'    => 12,
    ];

    /* ============================================================
     * HELPER — Nama bulan hijriah → angka (case-insensitive)
     * ============================================================ */
    private function namaBulanKeAngka(string $nama): int
    {
        $map = [
            'muharram'      => 1,
            'safar'         => 2,
            'rabiul awal'   => 3,
            'rabiul akhir'  => 4,
            'jumadil awal'  => 5,
            'jumadil akhir' => 6,
            'rajab'         => 7,
            "sya'ban"       => 8,
            'syaban'        => 8,
            'ramadhan'      => 9,
            'ramadan'       => 9,
            'syawal'        => 10,
            "dzulqa'dah"    => 11,
            'dzulqadah'     => 11,
            'dzulhijjah'    => 12,
            'dzulhijah'     => 12,
        ];

        // Normalisasi: lowercase, trim, hapus spasi ganda
        $key = strtolower(trim(preg_replace('/\s+/', ' ', $nama)));

        return $map[$key] ?? 0;
    }

    /* ============================================================
     * INDEX — Daftar konversi tanggal dengan filter
     * ============================================================ */
    public function index(Request $request)
    {
        $data = KonversiTanggal::query()
            ->when($request->filled('cari'), function ($q) use ($request) {
                $cari = $request->cari;
                $q->where(function ($qq) use ($cari) {
                    $qq->where('tanggal', 'like', "%{$cari}%")
                       ->orWhere('tanggal_h', 'like', "%{$cari}%")
                       ->orWhere('bulan_h', 'like', "%{$cari}%")
                       ->orWhere('tahun_h', 'like', "%{$cari}%");
                });
            })
            ->when($request->filled('bulan_h'), fn($q) =>
                $q->where('bulan_h', $request->bulan_h))
            ->when($request->filled('tahun_h'), fn($q) =>
                $q->where('tahun_h', $request->tahun_h))
            ->when($request->filled('tanggal_dari'), fn($q) =>
                $q->whereDate('tanggal', '>=', $request->tanggal_dari))
            ->when($request->filled('tanggal_sampai'), fn($q) =>
                $q->whereDate('tanggal', '<=', $request->tanggal_sampai))
            ->orderBy('tanggal', 'desc')
            ->paginate(30)
            ->withQueryString();

        $bulanList = array_keys(self::BULAN_MAP);
        $tahunList = KonversiTanggal::distinct()
            ->orderBy('tahun_h', 'desc')
            ->pluck('tahun_h');

        return view('konversi-tanggal.index', compact(
            'data', 'bulanList', 'tahunList'
        ));
    }

    /* ============================================================
     * CREATE BULAN — Form input satu bulan hijriah (rentang masehi)
     * ============================================================ */
    public function createBulan()
    {
        // Default: bulan berjalan hijriah (jika ada di tabel)
        $today = KonversiTanggal::whereDate('tanggal', now()->toDateString())->first();

        return view('konversi-tanggal.create', [
            'defaultBulan' => $today?->bulan_h,
            'defaultTahun' => $today?->tahun_h,
        ]);
    }

    /* ============================================================
     * STORE BULAN — Simpan satu bulan hijriah (bulk insert)
     * ============================================================ */
    public function storeBulan(Request $request)
    {
        $validated = $request->validate([
            'tanggal_awal'  => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
            'bulan_h'       => 'required|string|max:50',
            'tahun_h'       => 'required|string|max:10',
        ]);

        $awal  = Carbon::parse($validated['tanggal_awal']);
        $akhir = Carbon::parse($validated['tanggal_akhir']);
        $jumlahHari = $awal->diffInDays($akhir) + 1;

        // Validasi: maksimal 30 hari
        if ($jumlahHari > 30) {
            return back()->withInput()->withErrors([
                'tanggal_akhir' => "Rentang tanggal maksimal 30 hari. Saat ini {$jumlahHari} hari.",
            ]);
        }
        if ($jumlahHari < 1) {
            return back()->withInput()->withErrors([
                'tanggal_akhir' => 'Rentang tanggal tidak valid.',
            ]);
        }

        $bulanH = trim($validated['bulan_h']);
        $tahunH = trim($validated['tahun_h']);

        // Petakan nama bulan ke angka
        $bulanAngka = $this->namaBulanKeAngka($bulanH);
        if ($bulanAngka === 0) {
            return back()->withInput()->withErrors([
                'bulan_h' => "Bulan hijriah '{$bulanH}' tidak dikenali. "
                    . "Gunakan: Muharram, Safar, Rabiul Awal, Rabiul Akhir, "
                    . "Jumadil Awal, Jumadil Akhir, Rajab, Sya'ban, Ramadhan, "
                    . "Syawal, Dzulqa'dah, atau Dzulhijjah.",
            ]);
        }

        $tahunAngka = (int) $tahunH;
        if ($tahunAngka < 1400 || $tahunAngka > 1500) {
            return back()->withInput()->withErrors([
                'tahun_h' => 'Tahun hijriah harus di antara 1400 dan 1500.',
            ]);
        }

        // Cek duplikat tanggal masehi (seluruh rentang)
        $tglCek = $awal->copy();
        while ($tglCek->lte($akhir)) {
            if (KonversiTanggal::whereDate('tanggal', $tglCek->toDateString())->exists()) {
                return back()->withInput()->withErrors([
                    'tanggal_awal' => "Tanggal masehi {$tglCek->format('Y-m-d')} "
                        . "sudah ada di tabel konversi. Hapus dulu baris tersebut "
                        . "atau gunakan tanggal lain.",
                ]);
            }
            $tglCek->addDay();
        }

        // Cek duplikat tanggal hijriah (hari 1 s.d. jumlahHari)
        for ($h = 1; $h <= $jumlahHari; $h++) {
            $tanggalH = sprintf('%04d-%02d-%02d', $tahunAngka, $bulanAngka, $h);
            if (KonversiTanggal::where('tanggal_h', $tanggalH)->exists()) {
                return back()->withInput()->withErrors([
                    'tanggal_awal' => "Tanggal hijriah {$tanggalH} sudah dipakai baris lain.",
                ]);
            }
        }

        // Susun baris
        $rows = [];
        $now  = now();
        $tgl  = $awal->copy();
        $hari = 1;

        while ($tgl->lte($akhir)) {
            $rows[] = [
                'tanggal'    => $tgl->toDateString(),
                'tanggal_h'  => sprintf('%04d-%02d-%02d', $tahunAngka, $bulanAngka, $hari),
                'hari_h'     => str_pad((string) $hari, 2, '0', STR_PAD_LEFT),
                'bulan_h'    => $bulanH,
                'tahun_h'    => (string) $tahunAngka,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $tgl->addDay();
            $hari++;
        }

        DB::transaction(function () use ($rows) {
            foreach (array_chunk($rows, 100) as $chunk) {
                KonversiTanggal::insert($chunk);
            }
        });

        return redirect()->route('konversi-tanggal.index')
            ->with('success', "Berhasil menyimpan {$jumlahHari} hari untuk bulan "
                . "{$bulanH} {$tahunAngka} H.");
    }

    /* ============================================================
     * EDIT — Form edit satu baris
     * ============================================================ */
    public function edit($id)
    {
        $item = KonversiTanggal::findOrFail($id);

        return view('konversi-tanggal.edit', compact('item'));
    }

    /* ============================================================
     * UPDATE — Simpan perubahan satu baris
     * ============================================================ */
    public function update(Request $request, $id)
    {
        $item = KonversiTanggal::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => 'required|date|unique:konversi_tanggal,tanggal,' . $id,
            'hari_h'  => 'required|integer|min:1|max:30',
            'bulan_h' => 'required|string|max:50',
            'tahun_h' => 'required|string|max:10',
        ]);

        $bulanH = trim($validated['bulan_h']);
        $tahunH = trim($validated['tahun_h']);

        // Petakan nama bulan ke angka
        $bulanAngka = $this->namaBulanKeAngka($bulanH);
        if ($bulanAngka === 0) {
            return back()->withInput()->withErrors([
                'bulan_h' => "Bulan hijriah '{$bulanH}' tidak dikenali.",
            ]);
        }

        $tahunAngka = (int) $tahunH;
        if ($tahunAngka < 1400 || $tahunAngka > 1500) {
            return back()->withInput()->withErrors([
                'tahun_h' => 'Tahun hijriah harus di antara 1400 dan 1500.',
            ]);
        }

        $hariAngka = (int) $validated['hari_h'];

        // Generate tanggal_h baru
        $tanggalH = sprintf('%04d-%02d-%02d', $tahunAngka, $bulanAngka, $hariAngka);

        // Cek duplikat tanggal_h selain dirinya
        $duplikat = KonversiTanggal::where('tanggal_h', $tanggalH)
            ->where('id', '!=', $id)
            ->exists();

        if ($duplikat) {
            return back()->withInput()->withErrors([
                'hari_h' => "Tanggal hijriah {$tanggalH} sudah dipakai baris lain.",
            ]);
        }

        $item->update([
            'tanggal'   => $validated['tanggal'],
            'tanggal_h' => $tanggalH,
            'hari_h'    => str_pad((string) $hariAngka, 2, '0', STR_PAD_LEFT),
            'bulan_h'   => $bulanH,
            'tahun_h'   => (string) $tahunAngka,
        ]);

        return redirect()->route('konversi-tanggal.index')
            ->with('success', 'Data konversi tanggal berhasil diperbarui.');
    }

    /* ============================================================
     * DESTROY — Hapus baris
     * ============================================================ */
    public function destroy($id)
    {
        KonversiTanggal::findOrFail($id)->delete();

        return redirect()->route('konversi-tanggal.index')
            ->with('success', 'Data konversi tanggal berhasil dihapus.');
    }

    /* ============================================================
    * BULK DESTROY — Hapus banyak baris sekaligus
    * ============================================================ */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'integer|exists:konversi_tanggal,id',
        ], [
            'ids.required' => 'Pilih minimal satu baris untuk dihapus.',
            'ids.min'      => 'Pilih minimal satu baris untuk dihapus.',
        ]);

        $jumlah = KonversiTanggal::whereIn('id', $validated['ids'])->delete();

        return redirect()->route('konversi-tanggal.index')
            ->with('success', "Berhasil menghapus {$jumlah} baris konversi tanggal.");
    }
}