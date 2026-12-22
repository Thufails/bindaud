<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold text-gray-700 mb-3">Heatmap Capaian (Entitas × Bulan)</h2>
    <p class="text-sm text-gray-500 mb-3">
        🟢 Capaian ≥ 100% · 🟡 Capaian 80–99% · 🔴 Capaian < 80% · ⚪ Tidak ada data
    </p>

    @if(empty($heatmap['entitas']))
        <p class="text-center text-gray-500 py-8">Tidak ada data.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-3 py-2 text-left sticky left-0 bg-gray-50 z-10">Entitas</th>
                        @foreach($heatmap['bulan'] as $bulan)
                            <th class="px-3 py-2 text-center whitespace-nowrap">{{ $bulan }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($heatmap['entitas'] as $e)
                        <tr class="border-t">
                            <td class="px-3 py-2 font-mono text-xs whitespace-nowrap sticky left-0 bg-white z-10">
                                {{ $e['kd_entitas'] }} — {{ $e['nama_entitas'] }}
                            </td>
                            @foreach($heatmap['bulan'] as $bulan)
                                @php
                                    $cell = $e['bulan'][$bulan];
                                    $capaian = $cell['capaian'];
                                    $bg = $capaian === null
                                        ? 'bg-gray-100 text-gray-400'
                                        : ($capaian >= 100 ? 'bg-green-500 text-white'
                                        : ($capaian >= 80 ? 'bg-yellow-400 text-yellow-900'
                                        : 'bg-red-500 text-white'));
                                @endphp
                                <td class="px-2 py-1 text-center {{ $bg }} text-xs font-semibold"
                                    title="Target: Rp {{ number_format($cell['target'], 0, ',', '.') }}&#10;Realisasi: Rp {{ number_format($cell['realisasi'], 0, ',', '.') }}&#10;Capaian: {{ $capaian !== null ? $capaian . '%' : '—' }}">
                                    {{ $capaian !== null ? $capaian . '%' : '—' }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>