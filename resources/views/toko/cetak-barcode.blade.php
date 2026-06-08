<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode — {{ $toko->barcode }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f2f5;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            min-height: 100vh;
            padding: 2rem 1rem;
            gap: 1.5rem;
        }

        .no-print { display: flex; gap: 12px; }
        .btn-print {
            padding: .6rem 1.5rem;
            background: #1A56DB; color: #fff;
            border: none; border-radius: 8px;
            font-size: 14px; font-weight: 600;
            cursor: pointer; font-family: inherit;
        }
        .btn-back {
            padding: .6rem 1.5rem;
            background: #fff; color: #374151;
            border: 1px solid #D1D5DB; border-radius: 8px;
            font-size: 14px; font-weight: 600;
            cursor: pointer; font-family: inherit;
            text-decoration: none;
        }

        .label-card {
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            padding: 2rem 2.5rem;
            width: 340px;
            text-align: center;
            box-shadow: 0 4px 24px rgba(0,0,0,.07);
        }

        .label-title {
            font-size: 11px;
            font-weight: 600;
            color: #9CA3AF;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 1.25rem;
        }

        .label-barcode-wrap {
            margin: 0 auto 1.25rem;
        }

        .label-barcode-wrap svg { width: 100%; }

        .label-code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            letter-spacing: 4px;
            margin-bottom: .5rem;
        }

        .label-nama {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: .25rem;
        }

        .label-coords {
            font-size: 10px;
            color: #9CA3AF;
            font-family: 'JetBrains Mono', monospace;
            line-height: 1.8;
        }

        .label-divider {
            border: none;
            border-top: 1px solid #F3F4F6;
            margin: 1rem 0;
        }

        .label-footer {
            font-size: 10px;
            color: #D1D5DB;
            letter-spacing: .5px;
        }

        /* ── Print rules ── */
        @media print {
            body { background: #fff; padding: 1cm; }
            .no-print { display: none !important; }
            .label-card { box-shadow: none; border: 1px solid #ccc; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="{{ route('toko.index') }}" class="btn-back">← Kembali</a>
        <button class="btn-print" onclick="window.print()">🖨️ Cetak</button>
    </div>

    <div class="label-card">
        <div class="label-title">Label Toko</div>

        <div class="label-barcode-wrap">
            <svg id="barcode"></svg>
        </div>

        <div class="label-code">{{ $toko->barcode }}</div>

        <hr class="label-divider">

        <div class="label-nama">{{ $toko->nama_toko }}</div>

        <div class="label-coords">
            Lat: {{ number_format($toko->latitude, 6) }}<br>
            Lng: {{ number_format($toko->longitude, 6) }}<br>
            Acc: {{ number_format($toko->accuracy, 1) }} m
        </div>

        <hr class="label-divider">

        <div class="label-footer">GeoSales &bull; Distribusi</div>
    </div>

    <script>
        JsBarcode('#barcode', '{{ $toko->barcode }}', {
            format:      'CODE128',
            lineColor:   '#111827',
            width:       2.5,
            height:      64,
            displayValue: false,
            margin:      8,
        });
    </script>
</body>
</html>
