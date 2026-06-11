<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a1a1a; }
        h1 { font-size: 20px; color: #4f46e5; border-bottom: 2px solid #4f46e5; padding-bottom: 8px; }
        h2 { font-size: 14px; color: #374151; margin-top: 20px; }
        .meta { color: #6b7280; font-size: 11px; margin-bottom: 20px; }
        .section { background: #f9fafb; padding: 12px; border-radius: 4px; margin-bottom: 16px; }
        .pv { background: #eef2ff; padding: 12px; border-left: 4px solid #4f46e5; }
    </style>
</head>
<body>
    <h1>{{ $meeting->title }}</h1>
    <div class="meta">
        Type : {{ $meeting->type }} &nbsp;|&nbsp; Date : {{ \Carbon\Carbon::parse($meeting->date_meeting)->format('d/m/Y') }}
    </div>

    <h2>Notes brutes</h2>
    <div class="section">{{ $meeting->raw_notes ?? 'Aucune note.' }}</div>

    <h2>PV généré par l'IA</h2>
    <div class="pv">{{ $meeting->generated_pv ?? 'PV non disponible.' }}</div>
</body>
</html>
