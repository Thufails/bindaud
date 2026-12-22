@extends('layouts.app')
@section('title', 'Import Realisasi Akun Lain')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Import Realisasi Akun Lain</h1>
        <a href="{{ route('target-realisasi-akun-lain.index') }}"
           class="text-sm text-gray-600 hover:text-gray-800">← Kembali</a>
    </div>

    @if(session('error'))
        <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    {{-- Download Template --}}
    <div class="bg-white p-6 rounded shadow mb-4">
        <h2 class="font-semibold mb-2 text-gray-800">📥 Download Template</h2>
        <p class="text-sm text-gray-600 mb-3">
            Unduh template Excel sesuai entitas untuk melihat format & daftar akun lain yang valid.
        </p>
        <form method="GET" action="{{ route('realisasi-akun-lain.import.template') }}"
              class="flex flex-col sm:flex-row gap-2">
            <select name="kd_entitas" required class="border rounded px-3 py-2 flex-1">
                <option value="">— Pilih Entitas —</option>
                @foreach($entitasList as $e)
                    <option value="{{ $e->kd_entitas }}">
                        {{ $e->kd_entitas }} — {{ $e->nama_entitas }}
                    </option>
                @endforeach
            </select>
            <button type="submit"
                    class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">
                Download Template
            </button>
        </form>
    </div>

    {{-- Upload --}}
    <div class="bg-white p-6 rounded shadow">
        <h2 class="font-semibold mb-2 text-gray-800">📤 Upload File</h2>
        <form method="POST" action="{{ route('realisasi-akun-lain.import.preview') }}"
              enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Entitas <span class="text-red-500">*</span></label>
                <select name="kd_entitas" required class="w-full border rounded px-3 py-2">
                    <option value="">— Pilih —</option>
                    @foreach($entitasList as $e)
                        <option value="{{ $e->kd_entitas }}" @selected(old('kd_entitas') === $e->kd_entitas)>
                            {{ $e->kd_entitas }} — {{ $e->nama_entitas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">File Excel <span class="text-red-500">*</span></label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                       class="w-full border rounded px-3 py-2">
                <p class="text-xs text-gray-500 mt-1">Maks 10 MB. Format: xlsx, xls, csv.</p>
            </div>
            <div class="pt-2">
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                    Upload & Preview
                </button>
            </div>
        </form>
    </div>
</div>
@endsection