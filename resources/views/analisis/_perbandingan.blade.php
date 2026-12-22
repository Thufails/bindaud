<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold text-gray-700 mb-3">Perbandingan Entitas ({{ count($perbandingan) }} entitas)</h2>

    @if(empty($perbandingan))
        <p class="text-gray-500 text-center py-8">Tidak ada data.</p>
    @else
        {{-- Bar chart top 10 --}}
        <div class="relative h-80 mb-6">
            <canvas id="chartPerbandingan"></canvas>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-3 py-2 text-left">#</th>
                        <th class="px-3 py-2 text-left">Entitas</th>
                        <th class="px-3 py-2 text-right">Target</th>
                        <th class="px-3 py-2 text-right">Realisasi</th>
                        <th class="px-3 py-2 text-right">Capaian</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($perbandingan as $i => $e)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-3 py-2">{{ $i + 1 }}</td>
                            <td class="px-3 py-2 font-mono text-xs">{{ $e['kd_entitas'] }} — {{ $e['nama_entitas'] }}</td>
                            <td class="px-3 py-2 text-right">{{ number_format($e['target'], 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right">{{ number_format($e['realisasi'], 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right">
                                @if($e['capaian'] !== null)
                                    <span class="{{ $e['capaian'] >= 100 ? 'text-green-700 font-semibold' : ($e['capaian'] >= 80 ? 'text-yellow-600' : 'text-red-600') }}">
                                        {{ $e['capaian'] }}%
                                    </span>
                                @else — @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@push('scripts')
<script>
(function () {
    const ctx = document.getElementById('chartPerbandingan');
    if (!ctx) return;

    const data = @json(array_slice($perbandingan, 0, 10));
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.map(d => d.nama_entitas),
            datasets: [{
                label: 'Capaian (%)',
                data: data.map(d => d.capaian),
                backgroundColor: data.map(d =>
                    d.capaian >= 100 ? 'rgba(34, 197, 94, 0.7)' :
                    d.capaian >= 80  ? 'rgba(234, 179, 8, 0.7)' :
                                       'rgba(239, 68, 68, 0.7)'
                ),
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { callback: (v) => v + '%' } } },
        },
    });
})();
</script>
@endpush