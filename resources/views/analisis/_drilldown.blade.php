<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold text-gray-700 mb-3">Drill-Down Per Akun (Hierarki)</h2>
    <p class="text-xs text-gray-500 mb-3">
        Klik untuk expand/collapse. Angka = nilai rollup (target & realisasi).
    </p>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Akun</th>
                    <th class="px-3 py-2 text-right">Target</th>
                    <th class="px-3 py-2 text-right">Realisasi</th>
                    <th class="px-3 py-2 text-right">Capaian</th>
                    <th class="px-3 py-2 text-right">Kontribusi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($drilldown as $a)
                    <tr class="border-t hover:bg-gray-50 drilldown-row"
                        data-level="{{ $a['level'] }}"
                        data-kd="{{ $a['kd_akun'] }}"
                        data-parent="{{ $a['induk'] ?? '' }}">
                        <td class="px-3 py-2" style="padding-left: {{ 12 + ($a['level'] * 20) }}px">
                            @if(($a['level'] ?? 0) > 0)
                                <span class="text-gray-400 mr-1">└</span>
                            @endif
                            <span class="font-mono text-xs text-gray-500">{{ $a['kd_akun'] }}</span>
                            <span class="{{ $a['is_root'] ? 'font-semibold' : '' }}">
                                {{ $a['nama_akun'] }}
                            </span>
                            @if($a['operasi'] === '-')
                                <span class="text-red-500 text-xs font-semibold">(−)</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-right whitespace-nowrap">
                            @if($a['target'] != 0)
                                <span class="text-blue-700">{{ number_format($a['target'], 0, ',', '.') }}</span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-right whitespace-nowrap">
                            @if($a['realisasi'] != 0)
                                <span class="text-green-700">{{ number_format($a['realisasi'], 0, ',', '.') }}</span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-right whitespace-nowrap">
                            @if($a['capaian'] !== null)
                                <span class="{{ $a['capaian'] >= 100 ? 'text-green-700' : 'text-red-600' }}">
                                    {{ number_format($a['capaian'], 2, ',', '.') }}%
                                </span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-right whitespace-nowrap">
                            @if($a['kontribusi'] !== null)
                                <div class="inline-flex items-center gap-1">
                                    <div class="w-16 h-2 bg-gray-200 rounded overflow-hidden">
                                        <div class="h-full bg-indigo-500"
                                             style="width: {{ min($a['kontribusi'], 100) }}%"></div>
                                    </div>
                                    <span class="text-xs">{{ $a['kontribusi'] }}%</span>
                                </div>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Legenda --}}
<div class="mt-3 text-xs text-gray-500">
    <strong>Keterangan:</strong>
    <span class="text-blue-700">■ Target</span> ·
    <span class="text-green-700">■ Realisasi</span> ·
    <span class="text-red-500">(−) pengurang</span> ·
    Kontribusi = persentase terhadap total root
</div>