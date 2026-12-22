@extends('layouts.app')
@section('title', 'Input Target Akun Lain')
@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-1">Input Target Akun Lain</h1>
    <p class="text-sm text-gray-500 mb-4">Target diinput untuk rentang tanggal sekaligus.</p>

    <form action="{{ route('target-akun-lain.store') }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Entitas <span class="text-red-500">*</span></label>
            <select name="kd_entitas" required class="w-full border rounded px-3 py-2">
                <option value="">— Pilih Entitas —</option>
                @foreach($entitasList as $e)
                    <option value="{{ $e->kd_entitas }}" {{ old('kd_entitas') === $e->kd_entitas ? 'selected' : '' }}>
                        {{ $e->kd_entitas }} — {{ $e->nama_entitas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Akun Lain <span class="text-red-500">*</span></label>
            <select name="kd_akun_lain" required class="w-full border rounded px-3 py-2">
                <option value="">— Pilih Akun Lain —</option>
                @foreach($akunLainList as $a)
                    <option value="{{ $a->kd_akun_lain }}" {{ old('kd_akun_lain') === $a->kd_akun_lain ? 'selected' : '' }}>
                        {{ $a->kd_akun_lain }} — {{ $a->nama_akun_lain }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Awal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_awal" value="{{ old('tanggal_awal', now()->startOfMonth()->toDateString()) }}"
                       required class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Akhir <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_akhir" value="{{ old('tanggal_akhir', now()->endOfMonth()->toDateString()) }}"
                       required class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Mode Distribusi <span class="text-red-500">*</span></label>
            <div class="flex gap-4 mt-1">
                <label class="inline-flex items-center gap-2">
                    <input type="radio" name="mode" value="bulanan" {{ old('mode', 'bulanan') === 'bulanan' ? 'checked' : '' }}>
                    <span>Bulanan (dibagi jumlah hari)</span>
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="radio" name="mode" value="harian" {{ old('mode') === 'harian' ? 'checked' : '' }}>
                    <span>Harian (nilai sama tiap hari)</span>
                </label>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nilai Target <span class="text-red-500">*</span></label>
            <input type="number" step="0.01" min="0" name="nilai_target" value="{{ old('nilai_target') }}"
                   required class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Keterangan</label>
            <textarea name="keterangan" rows="2" class="w-full border rounded px-3 py-2">{{ old('keterangan') }}</textarea>
        </div>

        <div class="flex gap-3">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Simpan Target</button>
            <a href="{{ route('target-realisasi-akun-lain.index') }}" class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>
@endsection