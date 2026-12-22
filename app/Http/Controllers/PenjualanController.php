<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePenjualanRequest;
use App\Http\Requests\UpdatePenjualanRequest;
use App\Models\Entitas;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penjualan::with(['entitas', 'produk', 'creator']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($x) => $x->where('no_transaksi', 'like', "%$q%")
                                       ->orWhereHas('produk', fn($p) => $p->where('nama_produk', 'like', "%$q%")));
        }
        if ($request->filled('kd_entitas')) {
            $query->where('kd_entitas', $request->kd_entitas);
        }
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $data = $query->orderByDesc('tanggal')
                    ->orderByDesc('id')
                    ->paginate(25)
                    ->withQueryString();

        $entitasList = Entitas::whereNotNull('induk')->orderBy('kd_entitas')->get();

        return view('penjualan.index', compact('data', 'entitasList'));
    }

    public function create()
    {
        $entitasList = Entitas::whereNotNull('induk')->orderBy('kd_entitas')->get();
        $produkList  = Produk::orderBy('nama_produk')->get();
        $noTransaksi = Penjualan::generateNoTransaksi(now()->toDateString());

        return view('penjualan.create', compact('entitasList', 'produkList', 'noTransaksi'));
    }

    public function store(StorePenjualanRequest $request)
    {
        $validated = $request->validated();
        $validated['no_transaksi'] = Penjualan::generateNoTransaksi($validated['tanggal']);
        $validated['total']        = round((float) $validated['qty'] * (float) $validated['harga_satuan'], 2);
        $validated['created_by']   = auth()->id();

        DB::transaction(fn() => Penjualan::create($validated));

        return redirect()->route('penjualan.index')
            ->with('success', "Penjualan {$validated['no_transaksi']} berhasil disimpan.");
    }

    public function edit(Penjualan $penjualan)
    {
        $entitasList = Entitas::whereNotNull('induk')->orderBy('kd_entitas')->get();
        $produkList  = Produk::orderBy('nama_produk')->get();
        return view('penjualan.edit', compact('penjualan', 'entitasList', 'produkList'));
    }

    public function update(UpdatePenjualanRequest $request, Penjualan $penjualan)
    {
        $validated = $request->validated();
        $validated['total'] = round((float) $validated['qty'] * (float) $validated['harga_satuan'], 2);

        $penjualan->update($validated);

        return redirect()->route('penjualan.index')
            ->with('success', 'Penjualan berhasil diperbarui.');
    }

    public function destroy(Penjualan $penjualan)
    {
        $penjualan->delete();
        return redirect()->route('penjualan.index')
            ->with('success', 'Penjualan berhasil dihapus.');
    }
}