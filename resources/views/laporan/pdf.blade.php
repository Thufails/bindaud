<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ $laporan->nomor_laporan }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; margin: 0; padding: 20px; }
        h1 { font-size: 16px; margin: 0 0 4px 0; }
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

    {{-- GRAFIK + ANALISIS --}}
    @foreach($settings as $s)
        @php
            $an = $analisisMap->get($s->id);
            $img = $chartImages[$s->id] ?? null;
        @endphp

        <div class="grafik-block">
            <div class="grafik-title">{{ $s->judul }}</div>
            <div class="grafik-kode">{{ $s->kode }} • {{ $s->jenis_grafik }} • {{ $s->periode }}</div>

            {{-- GRAFIK SEBAGAI GAMBAR BASE64 --}}
            @if($img)
                <img src="{{ $img }}" class="chart-img" alt="Grafik {{ $s->judul }}">
            @else
                <div class="no-image">Grafik tidak tersedia (export via tombol PDF di halaman laporan).</div>
            @endif

            {{-- Analisis --}}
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