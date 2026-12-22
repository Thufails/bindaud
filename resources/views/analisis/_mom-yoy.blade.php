<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold text-gray-700 mb-3">Pertumbuhan MoM & YoY</h2>

    {{-- Bar chart --}}
    <div class="relative h-80 mb-6">
        <canvas id="chartMoMYoY"></canvas>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Bulan</th>
                    <th class="px-3 py-2 text-right">Target</th>
                    <th class="px-3 py-2 text-right">Realisasi</th>
                    <th class="px-3 py-2 text-right">Capaian</th>
                    <th class="px-3 py-2 text-right">MoM</th>
                    <th class="px-3 py-2 text-right">YoY</th>
                </tr>
            </thead>
            <tbody>
                @foreach($momYoy['labels'] as $i => $label)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-3 py-2">{{ $label }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($momYoy['target'][$i], 0, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($momYoy['realisasi'][$i], 0, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right">
                            @if($momYoy['capaian'][$i] !== null)
                                <span class="{{ $momYoy['capaian'][$i] >= 100 ? 'text-green-700' : 'text-red-600' }}">
                                    {{ number_format($momYoy['capaian'][$i], 2, ',', '.') }}%
                                </span>
                            @else — @endif
                        </td>
                        <td class="px-3 py-2 text-right">
                            @if($momYoy['mom'][$i] !== null)
                                <span class="{{ $momYoy['mom'][$i] >= 0 ? 'text-green-700' : 'text-red-600' }} font-semibold">
                                    {{ $momYoy['mom'][$i] >= 0 ? '+' : '' }}{{ $momYoy['mom'][$i] }}%
                                </span>
                            @else — @endif
                        </td>
                        <td class="px-3 py-2 text-right">
                            @if($momYoy['yoy'][$i] !== null)
                                <span class="{{ $momYoy['yoy'][$i] >= 0 ? 'text-green-700' : 'text-red-600' }} font-semibold">
                                    {{ $momYoy['yoy'][$i] >= 0 ? '+' : '' }}{{ $momYoy['yoy'][$i] }}%
                                </span>
                            @else — @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const ctx = document.getElementById('chartMoMYoY');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($momYoy['labels']),
            datasets: [
                {
                    label: 'MoM (%)',
                    data: @json($momYoy['mom']),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.3,
                    fill: true,
                },
                {
                    label: 'YoY (%)',
                    data: @json($momYoy['yoy']),
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    tension: 0.3,
                    fill: true,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        label: (c) => c.dataset.label + ': ' + Number(c.parsed.y || 0).toFixed(2) + '%',
                    },
                },
            },
            scales: {
                y: {
                    ticks: { callback: (v) => v + '%' },
                    grid: { color: (ctx) => ctx.tick.value === 0 ? '#999' : '#e5e7eb' },
                },
            },
        },
    });
})();
</script>
@endpush