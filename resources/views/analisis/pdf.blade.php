<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        .info { font-size: 10px; color: #666; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background: #f3f4f6; padding: 6px; text-align: left; border: 1px solid #ddd; font-size: 10px; }
        td { padding: 5px; border: 1px solid #ddd; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { position: fixed; bottom: 0; font-size: 8px; color: #999; }
    </style>
</head>
<body>
    <h1>{{ $judul }}</h1>
    <div class="info">
        Entitas: <strong>{{ $kdEntitas }}</strong> |
        Periode: <strong>{{ $tglAwal }}</strong> s/d <strong>{{ $tglAkhir }}</strong> |
        Dicetak: {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                @foreach($headers as $h)
                    <th>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
                <tr>
                    @foreach($row as $i => $cell)
                        <td class="{{ $i > 1 ? 'text-right' : '' }}">
                            @if(is_numeric($cell))
                                {{ number_format($cell, 0, ',', '.') }}
                            @else
                                {{ $cell }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Monitoring Target & Realisasi — Dicetak dari Sistem
    </div>
</body>
</html>