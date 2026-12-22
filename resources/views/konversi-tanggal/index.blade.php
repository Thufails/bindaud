@extends('layouts.app')

@section('title', 'Konversi Tanggal Hijriah')

@section('content')
{{-- Header + tombol aksi --}}
<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="text-2xl font-bold">Konversi Tanggal Hijriah</h1>
        <p class="text-sm text-gray-500">
            Pemetaan tanggal masehi ↔ hijriah.
        </p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('konversi-tanggal.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            + Input Satu Bulan
        </a>
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="mb-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-sm text-gray-700 mb-1">Cari</label>
        <input type="text" name="cari" value="{{ request('cari') }}"
               placeholder="Tanggal / bulan / tahun..."
               class="border rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Bulan Hijriah</label>
        <select name="bulan_h" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            @foreach($bulanList as $b)
                <option value="{{ $b }}" {{ request('bulan_h') === $b ? 'selected' : '' }}>
                    {{ $b }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Tahun Hijriah</label>
        <select name="tahun_h" class="border rounded px-3 py-2">
            <option value="">— Semua —</option>
            @foreach($tahunList as $t)
                <option value="{{ $t }}" {{ request('tahun_h') === $t ? 'selected' : '' }}>
                    {{ $t }} H
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Dari</label>
        <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
               class="border rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm text-gray-700 mb-1">Sampai</label>
        <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
               class="border rounded px-3 py-2">
    </div>

    <button class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Filter</button>
    <a href="{{ route('konversi-tanggal.index') }}"
       class="text-gray-600 px-3 py-2 hover:underline">Reset</a>
</form>

{{-- Ringkasan --}}
<div class="mb-2 text-sm text-gray-600">
    Menampilkan {{ $data->count() }} dari {{ $data->total() }} baris
    @if($data->total() > 0)
        (halaman {{ $data->currentPage() }} / {{ $data->lastPage() }})
    @endif
</div>

{{-- Form hapus massal: bungkus tabel --}}
<form action="{{ route('konversi-tanggal.bulk-destroy') }}" method="POST" id="form-bulk">
    @csrf

    {{-- Toolbar aksi massal (muncul jika ada checkbox terpilih) --}}
    <div id="bulk-toolbar"
         class="hidden mb-2 bg-yellow-50 border border-yellow-300 rounded px-3 py-2 flex items-center justify-between">
        <div class="text-sm text-yellow-800">
            <strong id="bulk-count">0</strong> baris dipilih
        </div>
        <button type="button" onclick="hapusTerpilih()"
                class="bg-red-600 text-white px-3 py-1.5 rounded text-sm hover:bg-red-700">
            🗑️ Hapus Terpilih
        </button>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-center w-10">
                        <input type="checkbox" id="check-all"
                               class="rounded border-gray-300"
                               title="Pilih semua di halaman ini">
                    </th>
                    <th class="px-4 py-2 text-left">Tanggal Masehi</th>
                    <th class="px-4 py-2 text-left">Tanggal Hijriah</th>
                    <th class="px-4 py-2 text-center">Hari</th>
                    <th class="px-4 py-2 text-left">Bulan</th>
                    <th class="px-4 py-2 text-center">Tahun</th>
                    <th class="px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $row)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-3 py-2 text-center">
                            <input type="checkbox" name="ids[]" value="{{ $row->id }}"
                                   class="row-checkbox rounded border-gray-300">
                        </td>
                        <td class="px-4 py-2 whitespace-nowrap">
                            {{ $row->tanggal->format('Y-m-d') }}
                        </td>
                        <td class="px-4 py-2 whitespace-nowrap font-mono text-xs text-emerald-700">
                            {{ $row->tanggal_h }}
                        </td>
                        <td class="px-4 py-2 text-center">{{ $row->hari_h }}</td>
                        <td class="px-4 py-2">{{ $row->bulan_h }}</td>
                        <td class="px-4 py-2 text-center">{{ $row->tahun_h }}</td>
                        <td class="px-4 py-2 text-center whitespace-nowrap">
                            <a href="{{ route('konversi-tanggal.edit', $row->id) }}"
                               class="text-indigo-600 hover:underline mr-2">Edit</a>
                            {{-- Tombol hapus per baris — tidak di dalam form agar bisa submit sendiri --}}
                            <button type="button"
                                    onclick="hapusSatu({{ $row->id }}, '{{ $row->tanggal->format('Y-m-d') }} → {{ $row->tanggal_h }}')"
                                    class="text-red-600 hover:underline">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            Belum ada data konversi.
                            <a href="{{ route('konversi-tanggal.create') }}"
                               class="text-indigo-600 hover:underline">Tambah Konversi</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</form>

{{-- Form terpisah untuk hapus per baris --}}
<form id="form-hapus-satu" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

{{-- Pagination --}}
<div class="mt-4">
    {{ $data->withQueryString()->links() }}
</div>
@endsection

@push('scripts')
<script>
(function () {
    const checkAll     = document.getElementById('check-all');
    const rowChecks    = () => document.querySelectorAll('.row-checkbox');
    const bulkToolbar  = document.getElementById('bulk-toolbar');
    const bulkCount    = document.getElementById('bulk-count');
    const formBulk     = document.getElementById('form-bulk');
    const formHapusSatu = document.getElementById('form-hapus-satu');

    // Update tampilan toolbar berdasarkan jumlah checkbox terpilih
    function updateToolbar() {
        const checked = document.querySelectorAll('.row-checkbox:checked');
        const total   = rowChecks().length;

        bulkCount.textContent = checked.length;

        if (checked.length > 0) {
            bulkToolbar.classList.remove('hidden');
        } else {
            bulkToolbar.classList.add('hidden');
        }

        // Sync check-all (checked / indeterminate / unchecked)
        if (checkAll) {
            checkAll.checked = total > 0 && checked.length === total;
            checkAll.indeterminate = checked.length > 0 && checked.length < total;
        }
    }

    // Check-all toggle
    if (checkAll) {
        checkAll.addEventListener('change', function () {
            rowChecks().forEach(cb => cb.checked = this.checked);
            updateToolbar();
        });
    }

    // Per-checkbox toggle
    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('row-checkbox')) {
            updateToolbar();
        }
    });

    // Hapus massal
    window.hapusTerpilih = function () {
        const checked = document.querySelectorAll('.row-checkbox:checked');
        if (checked.length === 0) {
            alert('Pilih minimal satu baris.');
            return;
        }
        if (!confirm(`Hapus ${checked.length} baris konversi tanggal yang dipilih?`)) {
            return;
        }
        formBulk.submit();
    };

    // Hapus satu baris
    window.hapusSatu = function (id, label) {
        if (!confirm(`Hapus konversi tanggal ${label}?`)) {
            return;
        }
        formHapusSatu.action = `/konversi-tanggal/${id}`;
        formHapusSatu.submit();
    };

    // Init
    updateToolbar();
})();
</script>
@endpush