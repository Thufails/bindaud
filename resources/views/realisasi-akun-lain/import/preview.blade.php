@extends('layouts.app')
@section('title', 'Preview Import Akun Lain')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold mb-1">Preview Import Realisasi Akun Lain</h1>
    <p class="text-sm text-gray-500 mb-4">
        Entitas <span class="font-mono font-semibold">{{ $kdEntitas }}</span>
    </p>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
        <div class="bg-blue-50 border border-blue-200 rounded p-3">
            <div class="text-xs text-blue-700 uppercase">Total Baris</div>
            <div class="text-2xl font-bold text-blue-800">{{ $total }}</div>
        </div>
        <div class="bg-green-50 border border-green-200 rounded p-3">
            <div class="text-xs text-green-700 uppercase">Valid</div>
            <div class="text-2xl font-bold text-green-800">{{ count($valid) }}</div>
        </div>
        <div class="bg-red-50 border border-red-200 rounded p-3">
            <div class="text-xs text-red-700 uppercase">Error</div>
            <div class="text-2xl font-bold text-red-800">{{ count($errors) }}</div>
        </div>
    </div>

    {{-- Error --}}
    @if(count($errors) > 0)
        <div class="bg-white rounded shadow mb-4">
            <div class="px-4 py-3 border-b flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
                <h2 class="font-semibold text-red-700">⚠️ Baris Error ({{ count($errors) }})</h2>
                <a href="{{ route('realisasi-akun-lain.import.errors', $token) }}"
                   class="text-sm text-indigo-600 hover:underline">Download Error Excel</a>
            </div>
            <div class="overflow-x-auto max-h-80 overflow-y-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-red-50 text-red-800 text-xs sticky top-0">
                        <tr>
                            <th class="px-3 py-2 text-left">Baris</th>
                            <th class="px-3 py-2 text-left">kd_akun_lain</th>
                            <th class="px-3 py-2 text-left">tanggal</th>
                            <th class="px-3 py-2 text-right">target</th>
                            <th class="px-3 py-2 text-right">realisasi</th>
                            <th class="px-3 py-2 text-left">Error</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($errors as $e)
                            <tr>
                                <td class="px-3 py-2">{{ $e['baris'] }}</td>
                                <td class="px-3 py-2 font-mono">{{ $e['data']['kd_akun_lain'] ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $e['data']['tanggal'] ?? '-' }}</td>
                                <td class="px-3 py-2 text-right">{{ number_format($e['data']['nilai_target'] ?? 0, 0, ',', '.') }}</td>
                                <td class="px-3 py-2 text-right">{{ number_format($e['data']['nilai_realisasi'] ?? 0, 0, ',', '.') }}</td>
                                <td class="px-3 py-2 text-red-700">{{ $e['error'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 bg-yellow-50 border-t border-yellow-200 text-sm text-yellow-800">
                💡 Baris error <strong>tidak akan diimport</strong>. Hanya baris valid yang disimpan.
            </div>
        </div>
    @endif

    {{-- Valid --}}
    @if(count($valid) > 0)
        <div class="bg-white rounded shadow mb-4">
            <div class="px-4 py-3 border-b">
                <h2 class="font-semibold text-green-700">✅ Baris Valid ({{ count($valid) }})</h2>
            </div>
            <div class="overflow-x-auto max-h-96 overflow-y-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-green-50 text-green-800 text-xs sticky top-0">
                        <tr>
                            <th class="px-3 py-2 text-left">Baris</th>
                            <th class="px-3 py-2 text-left">kd_akun_lain</th>
                            <th class="px-3 py-2 text-left">tanggal</th>
                            <th class="px-3 py-2 text-right">target</th>
                            <th class="px-3 py-2 text-right">realisasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($valid as $v)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-500">{{ $v['baris'] }}</td>
                                <td class="px-3 py-2 font-mono">{{ $v['data']['kd_akun_lain'] }}</td>
                                <td class="px-3 py-2">{{ $v['data']['tanggal'] }}</td>
                                <td class="px-3 py-2 text-right">{{ number_format($v['data']['nilai_target'] ?? 0, 0, ',', '.') }}</td>
                                <td class="px-3 py-2 text-right">{{ number_format($v['data']['nilai_realisasi'] ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Aksi --}}
    <div class="bg-white p-4 rounded shadow flex flex-col sm:flex-row gap-3">
        @if(count($valid) > 0)
            <form action="{{ route('realisasi-akun-lain.import.confirm', $token) }}" method="POST"
                  onsubmit="return confirm('Import {{ count($valid) }} baris valid? Baris yang sudah ada akan di-update.');">
                @csrf
                <button type="submit"
                        class="bg-indigo-600 text-white px-5 py-2 rounded hover:bg-indigo-700 font-medium">
                    ✅ Import {{ count($valid) }} Baris Valid
                </button>
            </form>
        @else
            <div class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded text-sm">
                Tidak ada baris valid untuk diimport.
            </div>
        @endif

        <a href="{{ route('realisasi-akun-lain.import.upload') }}"
           class="px-5 py-2 rounded border hover:bg-gray-50 text-center">
            Batal
        </a>
    </div>
</div>
@endsection