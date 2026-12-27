{{-- layout khusus PDF: DomPDF tidak mendukung Tailwind/flexbox, jadi pakai CSS biasa --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <style>
        * { font-family: "DejaVu Sans", sans-serif; }
        body { font-size: 10px; color: #1e293b; margin: 0; }
        .kop { border-bottom: 2px solid #2d4499; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h1 { font-size: 16px; margin: 0; color: #2d4499; }
        .kop p { margin: 2px 0 0; color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #2d4499; color: #ffffff; font-weight: bold; }
        tr:nth-child(even) td { background: #f1f5f9; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .kosong { text-align: center; color: #94a3b8; padding: 20px; }
        .footer { margin-top: 12px; color: #64748b; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Poliklinik — @yield('title')</h1>
        <p>Dicetak pada {{ now()->locale('id')->translatedFormat('d F Y, H:i') }}</p>
    </div>

    @yield('content')
</body>
</html>
