<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold text-gray-700 mb-3">Analisis per Akun (Group)</h2>

    {{-- Doughnut chart kontribusi --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <h3 class="text-sm font-semibold text-gray-600 mb-2">Kontribusi Realisasi</h3>
            <div class="relative h-64">
                <canvas id="chartKontribusi"></canvas>
            </div>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-gray-600 mb-2">Capaian per Akun</h3>
            <div class="relative h-64">
                <canvas id="chartCapaianAkun"></canvas>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Kode</th>
                    <th class="px-3 py-2 text-left">Nama Akun</th>
                    <th class="px-3 py-2 text-right">Target</th>
                    <th class="px-3 py-2 text-right">Realisasi</th>
                    <th class="px-3 py-2 text-right">Capaian</th>
                    <th class="px-3 py-2 text-right">Kontribusi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($perAkun as $a)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-3 py-2 font-mono">{{ $a['kd_akun'] }}</td>
                        <td class="px-3 py-2">{{ $a['nama_akun'] }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($a['target'], 0, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($a['realisasi'], 0, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right">
                            @if($a['capaian'] !== null)
                                <span class="{{ $a['capaian'] >= 100 ? 'text-green-700' : 'text-red-600' }}">
                                    {{ $a['capaian'] }}%
                                </span>
                            @else — @endif
                        </td>
                        <td class="px-3 py-2 text-right">{{ $a['kontribusi'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const perAkun = @json($perAkun);

    const ctxKontribusi = document.getElementById('chartKontribusi');
    if (ctxKontribusi) {
        new Chart(ctxKontribusi, {
            type: 'doughnut',
            data: {
                labels: perAkun.map(a => a.nama_akun),
                datasets: [{
                    data: perAkun.map(a => Math.abs(a.realisasi)),
                    backgroundColor: [
                        '#6366f1', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4',
                    ],
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (c) => c.label + ': Rp ' + Number(c.parsed).toLocaleString('id-ID'),
                        },
                    },
                },
            },
        });
    }

    const ctxCapaian = document.getElementById('chartCapaianAkun');
    if (ctxCapaian) {
        new Chart(ctxCapaian, {
            type: 'bar',
            data: {
                labels: perAkun.map(a => a.nama_akun),
                datasets: [{
                    label: 'Capaian (%)',
                    data: perAkun.map(a => a.capaian),
                    backgroundColor: perAkun.map(a =>
                        a.capaian >= 100 ? '#22c55e' : a.capaian >= 80 ? '#eab308' : '#ef4444'
                    ),
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true, ticks: { callback: (v) => v + '%' } } },
            },
        });
    }
})();
</script>
@endpush