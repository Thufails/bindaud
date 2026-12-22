<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold text-gray-700 mb-3">Deteksi Anomali (Z-Score > 2.5)</h2>

    @if(empty($anomali))
        <p class="text-center text-gray-500 py-8">✅ Tidak ada anomali terdeteksi.</p>
    @else
        <p class="text-sm text-gray-600 mb-3">
            Ditemukan <strong>{{ count($anomali) }}</strong> data tidak wajar. Periksa apakah ada kesalahan input.
        </p>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-3 py-2 text-left">Tanggal</th>
                        <th class="px-3 py-2 text-left">Kode Akun</th>
                        <th class="px-3 py-2 text-left">Nama Akun</th>
                        <th class="px-3 py-2 text-right">Nilai</th>
                        <th class="px-3 py-2 text-right">Rata-rata</th>
                        <th class="px-3 py-2 text-right">Z-Score</th>
                        <th class="px-3 py-2 text-center">Tipe</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($anomali as $a)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-3 py-2 font-mono whitespace-nowrap">{{ $a['tanggal'] }}</td>
                            <td class="px-3 py-2 font-mono text-xs text-gray-600">{{ $a['kd_akun'] }}</td>
                            <td class="px-3 py-2 font-medium">{{ $a['nama_akun'] }}</td>
                            <td class="px-3 py-2 text-right whitespace-nowrap">{{ number_format($a['nilai'], 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right whitespace-nowrap text-gray-500">{{ number_format($a['rata_rata'], 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right font-mono">
                                <span class="{{ $a['z_score'] > 0 ? 'text-red-600' : 'text-orange-600' }} font-semibold">
                                    {{ $a['z_score'] > 0 ? '+' : '' }}{{ $a['z_score'] }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-center">
                                @if($a['tipe'] === 'lonjakan')
                                    <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded whitespace-nowrap">📈 Lonjakan</span>
                                @else
                                    <span class="text-xs bg-orange-100 text-orange-700 px-2 py-0.5 rounded whitespace-nowrap">📉 Penurunan</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>