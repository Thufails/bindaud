<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ $laporan->nomor_laporan }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; margin: 0; padding: 20px; }
        h1 { font-size: 16px; margin: 0 0 4px 0; }
        h2 { font-size: 12px; margin: 14px 0 6px 0; border-bottom: 1px solid #ccc; padding-bottom: 3px; }
        .header { border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 14px; }
        .meta { font-size: 10px; color: #555; }
        .meta strong { color: #222; }
        .keterangan { background: #f5f5f5; padding: 8px; border-left: 3px solid #2563eb; margin: 10px 0; font-size: 10px; }
        .grafik-block { page-break-inside: avoid; margin-bottom: 18px; border: 1px solid #e5e5e5; padding: 10px; }
        .grafik-title { font-weight: bold; font-size: 11px; margin-bottom: 2px; }
        .grafik-kode { font-size: 9px; color: #888; margin-bottom: 6px; }
        .chart-img { width: 100%; max-height: 300px; margin: 6px 0; }
        .no-image { font-size: 9px; color: #999; padding: 20px; text-align: center; background: #fafafa; border: 1px dashed #ddd; }
        .analisis { background: #fafafa; border: 1px solid #e5e5e5; padding: 8px; font-size: 10px; white-space: pre-line; margin-top: 6px; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 9px; color: #999; border-top: 1px solid #ddd; padding-top: 4px; }
        table.data { width: 100%; border-collapse: collapse; font-size: 9px; margin-bottom: 14px; }
        table.data th, table.data td { border: 1px solid #ddd; padding: 4px; }
        table.data th { background: #f0f0f0; text-align: left; }
        table.data td.num { text-align: right; }
        table.data tr.total { background: #f0f0f0; font-weight: bold; }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <h1>Laporan Analisis Grafik</h1>
        <div class="meta">
            Nomor: <strong>{{ $laporan->nomor_laporan }}</strong> &nbsp;•&nbsp;
            Entitas: <strong>{{ $laporan->entitas->nama_entitas ?? $laporan->kd_entitas }}</strong> ({{ $laporan->kd_entitas }}) &nbsp;•&nbsp;
            Periode: <strong>{{ $laporan->tanggal_awal->format('d/m/Y') }}</strong> s/d <strong>{{ $laporan->tanggal_akhir->format('d/m/Y') }}</strong>
            <br>
            Dibuat: {{ $laporan->created_at->format('d/m/Y H:i') }}
            @if($laporan->user) oleh {{ $laporan->user->name }} @endif
        </div>
    </div>

    @if($laporan->keterangan)
        <div class="keterangan">
            <strong>Keterangan:</strong><br>
            {{ $laporan->keterangan }}
        </div>
    @endif

        {{-- ===== RINGKASAN LABA RUGI ===== --}}
    @if(isset($laba))
        @php
            $targetRows    = $laba['detailTargetRoot']    ?? [];
            $realisasiRows = $laba['detailRealisasiRoot'] ?? [];

            // Gabungkan berdasarkan kd_akun (atau index jika kd kosong)
            $byKode = [];
            foreach ($targetRows as $i => $t) {
                $kd = $t['kd_akun'] ?? ('__idx_' . $i);
                if (! isset($byKode[$kd])) $byKode[$kd] = ['kd' => $kd, 'nama' => $t['nama_akun'] ?? '-', 'target' => 0, 'realisasi' => 0];
                $byKode[$kd]['target'] = (float) ($t['nilai'] ?? 0);
                if (! empty($t['nama_akun'])) $byKode[$kd]['nama'] = $t['nama_akun'];
            }
            foreach ($realisasiRows as $i => $r) {
                $kd = $r['kd_akun'] ?? ('__idx_' . $i);
                if (! isset($byKode[$kd])) $byKode[$kd] = ['kd' => $kd, 'nama' => $r['nama_akun'] ?? '-', 'target' => 0, 'realisasi' => 0];
                $byKode[$kd]['realisasi'] = (float) ($r['nilai'] ?? 0);
                if (! empty($r['nama_akun'])) $byKode[$kd]['nama'] = $r['nama_akun'];
            }
            // Urutkan berdasarkan kd (00, 04, 05, ...)
            ksort($byKode);
        @endphp

        <h2>Ringkasan Laba Rugi</h2>
        <table class="data">
            <thead>
                <tr>
                    <th style="width:50%">Keterangan</th>
                    <th style="width:25%;text-align:right">Target</th>
                    <th style="width:25%;text-align:right">Realisasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($byKode as $row)
                    <tr>
                        <td>
                            <span style="font-family:monospace;color:#888;font-size:8px">{{ $row['kd'] }}</span>
                            {{ $row['nama'] }}
                        </td>
                        <td class="num">{{ number_format($row['target'], 0, ',', '.') }}</td>
                        <td class="num">
                            @if($row['realisasi'] == 0)
                                —
                            @else
                                {{ number_format($row['realisasi'], 0, ',', '.') }}
                            @endif
                        </td>
                    </tr>
                @endforeach

                <tr class="total">
                    <td>Laba Bersih</td>
                    <td class="num">{{ number_format((float) ($laba['labaTarget'] ?? 0), 0, ',', '.') }}</td>
                    <td class="num">{{ number_format((float) ($laba['labaRealisasi'] ?? 0), 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    @endif

    {{-- ===== TABEL RINGKASAN AKUN ===== --}}
    @if(isset($baris) && $baris->count() > 0)
        <h2>Rincian Target &amp; Realisasi per Akun</h2>
        <table class="data">
            <thead>
                <tr>
                    <th style="width:80px">Kode</th>
                    <th>Nama Akun</th>
                    <th style="width:100px;text-align:right">Target</th>
                    <th style="width:100px;text-align:right">Realisasi</th>
                    <th style="width:70px;text-align:right">Capaian</th>
                </tr>
            </thead>
            <tbody>
                @foreach($baris as $b)
                    @php $akun = $b['akun']; $depth = $b['depth'] ?? 0; @endphp
                    <tr>
                        <td style="font-family:monospace">{{ $akun->kd_akun }}</td>
                        <td style="padding-left:{{ 4 + $depth * 10 }}px">{{ $akun->nama_akun }}</td>
                        <td class="num">{{ number_format($b['target'], 0, ',', '.') }}</td>
                        <td class="num">{{ number_format($b['realisasi'], 0, ',', '.') }}</td>
                        <td class="num">{{ $b['capaian'] !== null ? $b['capaian'] . '%' : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @php $analisisTabel = $analisisMap->get(0); @endphp
        @if($analisisTabel && $analisisTabel->analisis)
            <div class="analisis" style="margin-bottom:14px">
                <strong>Analisis Tabel:</strong><br>
                {{ $analisisTabel->analisis }}
            </div>
        @endif
    @endif

    {{-- ===== GRAFIK + ANALISIS ===== --}}
    @foreach($settings as $s)
        @php
            $an = $analisisMap->get($s->id);
            $img = $chartImages[$s->id] ?? null;
        @endphp

        <div class="grafik-block">
            <div class="grafik-title">{{ $s->judul }}</div>
            <div class="grafik-kode">{{ $s->kode }} • {{ $s->jenis_grafik }} • {{ $s->periode }}</div>

            @if($img)
                <img src="{{ $img }}" class="chart-img" alt="Grafik {{ $s->judul }}">
            @else
                <div class="no-image">Grafik tidak tersedia (export via tombol PDF di halaman laporan).</div>
            @endif

            <div class="analisis">
                <strong>Analisis:</strong><br>
                {{ $an->analisis ?? '—' }}
            </div>
        </div>
    @endforeach

    <div class="footer">
        Dicetak {{ now()->format('d/m/Y H:i') }} • {{ config('app.name') }}
    </div>

</body>
</html>