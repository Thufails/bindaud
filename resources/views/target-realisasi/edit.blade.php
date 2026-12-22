@extends('layouts.app')

@section('title', 'Edit Data Target/Realisasi')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Data Target / Realisasi</h1>

<form action="{{ route('target-realisasi.update', $targetRealisasi->id) }}" method="POST"
      class="bg-white p-6 rounded shadow max-w-2xl">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Entitas <span class="text-red-500">*</span></label>
        <select name="kd_entitas" required class="w-full border rounded px-3 py-2">
            <option value="">— Pilih Entitas —</option>
            @foreach($entitasList as $e)
                <option value="{{ $e->kd_entitas }}"
                    {{ old('kd_entitas', $targetRealisasi->kd_entitas) === $e->kd_entitas ? 'selected' : '' }}>
                    {{ $e->kd_entitas }} — {{ $e->nama_entitas }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Akun <span class="text-red-500">*</span></label>
        <select name="kd_akun" required class="w-full border rounded px-3 py-2">
            <option value="">— Pilih Akun —</option>
            @foreach($akunList as $a)
                <option value="{{ $a->kd_akun }}"
                    {{ old('kd_akun', $targetRealisasi->kd_akun) === $a->kd_akun ? 'selected' : '' }}>
                    {{ $a->kd_akun }} — {{ $a->nama_akun }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Tanggal <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal" id="tanggal"
               value="{{ old('tanggal', \Carbon\Carbon::parse($targetRealisasi->tanggal)->format('Y-m-d')) }}"
               required class="w-full border rounded px-3 py-2">
    </div>

    {{-- FIELD HIJRIAH --}}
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

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nilai Target</label>
        <input type="number" step="0.01" min="0" name="nilai_target"
               value="{{ old('nilai_target', $targetRealisasi->nilai_target) }}"
               placeholder="Kosongkan jika tidak ada target"
               class="w-full border rounded px-3 py-2">
        <p class="text-xs text-gray-500 mt-1">Kosongkan jika baris ini hanya berisi realisasi.</p>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nilai Realisasi</label>
        <input type="number" step="0.01" min="0" name="nilai_realisasi"
               value="{{ old('nilai_realisasi', $targetRealisasi->nilai_realisasi) }}"
               placeholder="Kosongkan jika belum ada realisasi"
               class="w-full border rounded px-3 py-2">
        <p class="text-xs text-gray-500 mt-1">Kosongkan jika baris ini hanya berisi target.</p>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium mb-1">Keterangan</label>
        <textarea name="keterangan" rows="2"
                  class="w-full border rounded px-3 py-2">{{ old('keterangan', $targetRealisasi->keterangan) }}</textarea>
    </div>

    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
        <a href="{{ route('target-realisasi.index') }}"
           class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
    </div>
</form>

@if($adaHijriah ?? false)
<script>
(function () {
    const inputTanggal  = document.getElementById('tanggal');
    const inputHijriah  = document.getElementById('tanggal_hijriah');
    const URL_KONVERSI  = "{{ route('konversi.ajax') }}";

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