@extends('layouts.app')

@section('title', 'Input Realisasi')

@section('content')
<div class="max-w-5xl">
    <h1 class="text-2xl font-bold mb-1">Input Realisasi</h1>
    <p class="text-sm text-gray-500 mb-4">
        Isi realisasi untuk <strong>rentang tanggal</strong> sekaligus.
        Nilai default diisi otomatis sesuai mode distribusi, tapi <strong>bisa diubah manual</strong> per tanggal.
    </p>

    @if($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded mb-4 text-sm">
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('realisasi.store') }}" method="POST" id="form-realisasi"
          class="bg-white p-6 rounded shadow">
        @csrf

        {{-- Baris 1: Entitas & Akun --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">
                    Entitas <span class="text-red-500">*</span>
                </label>
                <select name="kd_entitas" id="kd_entitas" required
                        class="w-full border rounded px-3 py-2 @error('kd_entitas') border-red-500 @enderror">
                    <option value="">— Pilih Entitas —</option>
                    @foreach($entitasList as $e)
                        <option value="{{ $e->kd_entitas }}"
                            {{ old('kd_entitas') === $e->kd_entitas ? 'selected' : '' }}>
                            {{ $e->kd_entitas }} — {{ $e->nama_entitas }}
                        </option>
                    @endforeach
                </select>
                @error('kd_entitas')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Akun <span class="text-red-500">*</span>
                </label>
                <select name="kd_akun" id="kd_akun" required
                        class="w-full border rounded px-3 py-2 @error('kd_akun') border-red-500 @enderror">
                    <option value="">— Pilih Akun —</option>
                    @foreach($akunList as $a)
                        <option value="{{ $a->kd_akun }}"
                            {{ old('kd_akun') === $a->kd_akun ? 'selected' : '' }}>
                            {{ $a->kd_akun }} — {{ $a->nama_akun }}
                        </option>
                    @endforeach
                </select>
                @error('kd_akun')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Baris 2: Rentang Tanggal --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">
                    Tanggal Awal <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal_awal" id="tanggal_awal"
                       value="{{ old('tanggal_awal', now()->toDateString()) }}"
                       required class="w-full border rounded px-3 py-2 @error('tanggal_awal') border-red-500 @enderror">
                @error('tanggal_awal')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">
                    Tanggal Akhir <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir"
                       value="{{ old('tanggal_akhir', now()->toDateString()) }}"
                       required class="w-full border rounded px-3 py-2 @error('tanggal_akhir') border-red-500 @enderror">
                @error('tanggal_akhir')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Baris 3: Mode & Nilai --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">
                    Mode Distribusi <span class="text-red-500">*</span>
                </label>
                <div class="flex gap-4 mt-2">
                    <label class="inline-flex items-center gap-2">
                        <input type="radio" name="mode" value="harian" id="mode_harian"
                               {{ old('mode', 'harian') === 'harian' ? 'checked' : '' }}>
                        <span><strong>Harian</strong> — nilai sama tiap hari</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="radio" name="mode" value="bulanan" id="mode_bulanan"
                               {{ old('mode') === 'bulanan' ? 'checked' : '' }}>
                        <span><strong>Bulanan</strong> — nilai dibagi jumlah hari</span>
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">
                    Nilai Total Realisasi <span class="text-red-500">*</span>
                </label>
                <input type="number" step="0.01" min="0" name="nilai_realisasi" id="nilai"
                       value="{{ old('nilai_realisasi') }}" required
                       class="w-full border rounded px-3 py-2 @error('nilai_realisasi') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1" id="hint-nilai">
                    Mode harian: nilai per hari. Mode bulanan: nilai total periode.
                </p>
                @error('nilai_realisasi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Preview tabel --}}
        <div id="preview-wrap" class="hidden mb-4">
            <div class="rounded border border-indigo-200 bg-indigo-50 p-3 mb-2">
                <div class="font-semibold text-indigo-800" id="preview-title">Preview Distribusi</div>
                <div class="text-sm text-gray-700" id="preview-info"></div>
            </div>

            <div class="overflow-x-auto border rounded">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-3 py-2 text-left">Tanggal</th>

                            {{-- HEADER HIJRIAH: hanya tampil jika $adaHijriah --}}
                            @if($adaHijriah ?? false)
                                <th class="px-3 py-2 text-left">Tanggal Hijriah</th>
                            @endif

                            <th class="px-3 py-2 text-right">Target</th>
                            <th class="px-3 py-2 text-right">Realisasi (bisa diubah)</th>
                            <th class="px-3 py-2 text-right">Capaian</th>
                            <th class="px-3 py-2 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-preview"></tbody>
                    <tfoot class="bg-gray-100 font-semibold">
                        <tr>
                            <td class="px-3 py-2">TOTAL</td>
                            @if($adaHijriah ?? false)
                                <td></td>
                            @endif
                            <td class="px-3 py-2 text-right" id="total-target">0,00</td>
                            <td class="px-3 py-2 text-right" id="total-realisasi">0,00</td>
                            <td class="px-3 py-2 text-right" id="total-capaian">—</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div id="empty-hint" class="text-sm text-gray-500 mb-4">
            Pilih entitas, akun, dan rentang tanggal untuk melihat preview target & distribusi realisasi.
        </div>

        <div class="flex gap-3">
            <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Simpan Realisasi
            </button>
            <a href="{{ route('target-realisasi.index') }}"
               class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>

<script>
(function () {
    const DECIMALS    = 2;
    const ADA_HIJRIAH = {{ ($adaHijriah ?? false) ? 'true' : 'false' }};
    const f = Math.pow(10, DECIMALS);

    const fmt = (n) => new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: DECIMALS,
        maximumFractionDigits: DECIMALS,
    }).format(n);

    const bulatkan = (n) => Math.round((n + Number.EPSILON) * f) / f;

    const elEntitas    = document.getElementById('kd_entitas');
    const elAkun       = document.getElementById('kd_akun');
    const elAwal       = document.getElementById('tanggal_awal');
    const elAkhir      = document.getElementById('tanggal_akhir');
    const elNilai      = document.getElementById('nilai');
    const modeHarian   = document.getElementById('mode_harian');
    const modeBulanan  = document.getElementById('mode_bulanan');
    const previewWrap  = document.getElementById('preview-wrap');
    const previewTitle = document.getElementById('preview-title');
    const previewInfo  = document.getElementById('preview-info');
    const tbody        = document.getElementById('tbody-preview');
    const elTotalTarget    = document.getElementById('total-target');
    const elTotalRealisasi = document.getElementById('total-realisasi');
    const elTotalCapaian   = document.getElementById('total-capaian');
    const emptyHint    = document.getElementById('empty-hint');

    let serverRows = [];

    async function fetchRange() {
        const entitas = elEntitas.value;
        const akun    = elAkun.value;
        const awal    = elAwal.value;
        const akhir   = elAkhir.value;

        if (!entitas || !akun || !awal || !akhir || akhir < awal) {
            serverRows = [];
            renderPreview();
            return;
        }

        try {
            const url = `{{ route('api.target-realisasi-range') }}?kd_entitas=${encodeURIComponent(entitas)}&kd_akun=${encodeURIComponent(akun)}&tanggal_awal=${encodeURIComponent(awal)}&tanggal_akhir=${encodeURIComponent(akhir)}`;
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) throw new Error('Gagal memuat target (' + res.status + ')');
            const data = await res.json();
            serverRows = data.rows || [];
            previewTitle.textContent = `Preview — ${data.akun.nama_akun} (${data.jumlah_hari} hari)`;
        } catch (err) {
            console.error(err);
            serverRows = [];
        }

        renderPreview();
    }

    function renderPreview() {
        const nilaiTotal = parseFloat(elNilai.value) || 0;
        const isBulanan  = modeBulanan.checked;
        const jumlahHari = serverRows.length;

        if (jumlahHari === 0 || nilaiTotal <= 0) {
            previewWrap.classList.add('hidden');
            emptyHint.classList.remove('hidden');
            return;
        }

        previewWrap.classList.remove('hidden');
        emptyHint.classList.add('hidden');

        const nilaiBulat = bulatkan(nilaiTotal);
        let perHariArr = [];

        if (isBulanan) {
            const perHari  = bulatkan(nilaiBulat / jumlahHari);
            const subtotal = bulatkan(perHari * (jumlahHari - 1));
            const sisa     = bulatkan(nilaiBulat - subtotal);
            for (let i = 0; i < jumlahHari; i++) {
                perHariArr.push(i === jumlahHari - 1 ? sisa : perHari);
            }
            previewInfo.innerHTML =
                `Mode <strong>Bulanan</strong>: total <strong>${fmt(nilaiBulat)}</strong> dibagi ` +
                `<strong>${jumlahHari}</strong> hari → per hari <strong>${fmt(perHari)}</strong>, ` +
                `hari terakhir <strong>${fmt(sisa)}</strong> (agar total pas).`;
        } else {
            for (let i = 0; i < jumlahHari; i++) perHariArr.push(nilaiBulat);
            previewInfo.innerHTML =
                `Mode <strong>Harian</strong>: nilai <strong>${fmt(nilaiBulat)}</strong> per hari ` +
                `× <strong>${jumlahHari}</strong> hari = total <strong>${fmt(bulatkan(nilaiBulat * jumlahHari))}</strong>.`;
        }

        tbody.innerHTML = '';

        serverRows.forEach((row, idx) => {
            const tgl = row.tanggal;
            const target = row.target || 0;
            const sudahAdaRealisasi = row.sudah_ada_realisasi === true;
            const nilaiDefault = perHariArr[idx];
            const nilaiAwal = sudahAdaRealisasi ? (row.realisasi || 0) : nilaiDefault;

            // Hijriah dari API (hasil join di controller)
            let hijriahHtml = '<span class="text-gray-400">—</span>';
            if (ADA_HIJRIAH) {
                const h = row.hijriah;
                if (h && h.lengkap) {
                    hijriahHtml =
                        `<div class="font-medium text-emerald-700">${h.lengkap}</div>` +
                        `<div class="text-xs text-gray-500">${h.tanggal_h}</div>`;
                }
            }

            const tr = document.createElement('tr');
            tr.className = 'border-t ' + (sudahAdaRealisasi ? 'bg-yellow-50' : 'hover:bg-gray-50');

            const inputHtml = `
                <input type="number" step="0.01" min="0"
                       name="nilai_per_tanggal[${tgl}]"
                       value="${nilaiAwal}"
                       data-tanggal="${tgl}"
                       data-target="${target}"
                       data-existing="${sudahAdaRealisasi ? 1 : 0}"
                       class="input-realisasi w-32 border rounded px-2 py-1 text-right text-sm
                              ${sudahAdaRealisasi ? 'bg-yellow-100' : ''}">
            `;

            let statusHtml;
            if (sudahAdaRealisasi) {
                statusHtml = '<span class="text-xs bg-yellow-200 text-yellow-800 px-2 py-0.5 rounded">sudah ada — edit jika perlu</span>';
            } else {
                statusHtml = '<span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">baru</span>';
            }

            const hijriahTd = ADA_HIJRIAH
                ? `<td class="px-3 py-2 whitespace-nowrap">${hijriahHtml}</td>`
                : '';

            tr.innerHTML = `
                <td class="px-3 py-2 whitespace-nowrap">${tgl}</td>
                ${hijriahTd}
                <td class="px-3 py-2 text-right">${target > 0 ? fmt(target) : '<span class="text-gray-400">—</span>'}</td>
                <td class="px-3 py-2 text-right">${inputHtml}</td>
                <td class="px-3 py-2 text-right capaian-cell">—</td>
                <td class="px-3 py-2 text-center">${statusHtml}</td>
            `;

            tbody.appendChild(tr);
        });

        updateTotals();
    }

    function updateTotals() {
        let totalTarget = 0, totalRealisasi = 0;

        tbody.querySelectorAll('tr').forEach(tr => {
            const input = tr.querySelector('.input-realisasi');
            if (!input) return;

            const target = parseFloat(input.dataset.target) || 0;
            const nilai  = parseFloat(input.value) || 0;

            totalTarget += target;
            totalRealisasi += nilai;

            const capaianCell = tr.querySelector('.capaian-cell');
            if (target > 0) {
                const pct = (nilai / target) * 100;
                const color = pct >= 100 ? 'text-green-700 font-semibold' : 'text-red-600';
                capaianCell.innerHTML = `<span class="${color}">${pct.toFixed(2)}%</span>`;
            } else {
                capaianCell.innerHTML = '<span class="text-gray-400">no target</span>';
            }
        });

        elTotalTarget.textContent = fmt(totalTarget);
        elTotalRealisasi.textContent = fmt(totalRealisasi);

        if (totalTarget > 0) {
            const pct = (totalRealisasi / totalTarget) * 100;
            elTotalCapaian.innerHTML = `<span class="${pct >= 100 ? 'text-green-700' : 'text-red-600'}">${pct.toFixed(2)}%</span>`;
        } else {
            elTotalCapaian.textContent = '—';
        }
    }

    // Event binding
    [elEntitas, elAkun, elAwal, elAkhir].forEach(el => {
        el.addEventListener('change', fetchRange);
    });
    elNilai.addEventListener('input', renderPreview);
    [modeHarian, modeBulanan].forEach(el => el.addEventListener('change', renderPreview));

    tbody.addEventListener('input', function (e) {
        if (e.target.classList.contains('input-realisasi')) updateTaksiran();
    });

    function updateTaksiran() { updateTotals(); }

    // Initial load jika ada old() value
    if (elEntitas.value && elAkun.value) fetchRange();
    else renderPreview();
})();
</script>
@endsection