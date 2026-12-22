@extends('layouts.app')

@section('title', 'Edit Target/Realisasi Akun Lain')

@section('content')
<div class="max-w-3xl">
    <h1 class="text-2xl font-bold mb-1">Edit Target / Realisasi Akun Lain</h1>
    <p class="text-sm text-gray-500 mb-4">
        Satu baris = satu kombinasi entitas + akun lain + tanggal.
        Kosongkan salah satu nilai jika baris hanya berisi target atau realisasi.
    </p>

    <form action="{{ route('target-realisasi-akun-lain.update', $targetRealisasiAkunLain) }}"
          method="POST" class="bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        {{-- Baris 1: Entitas + Akun Lain --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Entitas <span class="text-red-500">*</span></label>
                <select name="kd_entitas" required
                        class="w-full border rounded px-3 py-2 @error('kd_entitas') border-red-500 @enderror">
                    <option value="">— Pilih Entitas —</option>
                    @foreach($entitasList as $e)
                        <option value="{{ $e->kd_entitas }}"
                            {{ old('kd_entitas', $targetRealisasiAkunLain->kd_entitas) === $e->kd_entitas ? 'selected' : '' }}>
                            {{ $e->kd_entitas }} — {{ $e->nama_entitas }}
                        </option>
                    @endforeach
                </select>
                @error('kd_entitas')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Akun Lain <span class="text-red-500">*</span></label>
                <select name="kd_akun_lain" required
                        class="w-full border rounded px-3 py-2 @error('kd_akun_lain') border-red-500 @enderror">
                    <option value="">— Pilih Akun Lain —</option>
                    @foreach($akunLainList as $a)
                        <option value="{{ $a->kd_akun_lain }}"
                            {{ old('kd_akun_lain', $targetRealisasiAkunLain->kd_akun_lain) === $a->kd_akun_lain ? 'selected' : '' }}>
                            {{ $a->kd_akun_lain }} — {{ $a->nama_akun_lain }}
                        </option>
                    @endforeach
                </select>
                @error('kd_akun_lain')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Baris 2: Tanggal --}}
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Tanggal <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal" id="tanggal"
                   value="{{ old('tanggal', $targetRealisasiAkunLain->tanggal->format('Y-m-d')) }}" required
                   class="w-full border rounded px-3 py-2 @error('tanggal') border-red-500 @enderror">
            @error('tanggal')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- 🔽 FIELD HIJRIAH: hanya tampil jika $adaHijriah --}}
        @if($adaHijriah ?? false)
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">
                    Tanggal Hijriah <span class="text-gray-400 font-normal">(otomatis)</span>
                </label>
                <input type="text" id="tanggal_hijriah" readonly
                       value="{{ $hijriahLengkap ?? '' }}"
                       placeholder="Akan terisi otomatis saat tanggal dipilih"
                       class="w-full border rounded px-3 py-2 bg-gray-50 text-emerald-700">
            </div>
        @endif

        {{-- Baris 3: Dua nilai terpisah --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nilai Target</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">Rp</span>
                    <input type="number" step="0.01" min="0" name="nilai_target"
                           value="{{ old('nilai_target', $targetRealisasiAkunLain->nilai_target) }}"
                           placeholder="0.00"
                           class="w-full border rounded pl-12 pr-3 py-2 text-right @error('nilai_target') border-red-500 @enderror">
                </div>
                @error('nilai_target')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika baris ini tidak punya target.</p>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nilai Realisasi</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">Rp</span>
                    <input type="number" step="0.01" min="0" name="nilai_realisasi"
                           value="{{ old('nilai_realisasi', $targetRealisasiAkunLain->nilai_realisasi) }}"
                           placeholder="0.00"
                           class="w-full border rounded pl-12 pr-3 py-2 text-right @error('nilai_realisasi') border-red-500 @enderror">
                </div>
                @error('nilai_realisasi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika baris ini belum ada realisasi.</p>
            </div>
        </div>

        {{-- Baris 4: Keterangan --}}
        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Keterangan</label>
            <textarea name="keterangan" rows="2"
                      class="w-full border rounded px-3 py-2 @error('keterangan') border-red-500 @enderror">{{ old('keterangan', $targetRealisasiAkunLain->keterangan) }}</textarea>
            @error('keterangan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Tombol aksi --}}
        <div class="flex gap-3">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
            <a href="{{ route('target-realisasi-akun-lain.index') }}"
               class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>

@if($adaHijriah ?? false)
<script>
(function () {
    const inputTanggal = document.getElementById('tanggal');
    const inputHijriah = document.getElementById('tanggal_hijriah');
    const URL_KONVERSI = "{{ route('konversi.ajax') }}";

    if (!inputTanggal || !inputHijriah) return;

    inputTanggal.addEventListener('change', function () {
        const tgl = this.value;
        if (!tgl) { inputHijriah.value = ''; return; }
        inputHijriah.value = 'Memuat...';
        fetch(`${URL_KONVERSI}?tanggal=${encodeURIComponent(tgl)}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            inputHijriah.value = (res && res.lengkap)
                ? res.lengkap + ' (' + res.tanggal_h + ')'
                : 'Tidak ditemukan di tabel konversi';
        })
        .catch(() => { inputHijriah.value = 'Gagal memuat data hijriah'; });
    });
})();
</script>
@endif
@endsection