<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Gallery Analytics Report' }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
        h1 { font-size: 22px; margin-bottom: 4px; }
        h2 { font-size: 16px; margin-top: 16px; margin-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #ccc; padding: 4px 6px; text-align: left; }
        th { background-color: #f0f0f0; }
        .section { margin-bottom: 12px; }
        .muted { color: #666; font-size: 11px; }
    </style>
</head>
<body>
    <h1>Gallery Analytics Report</h1>
    <div class="muted">Generated at: {{ ($generatedAt ?? now())->toDayDateTimeString() }}</div>

    @include('admin.analytics._report-content', ['analytics' => $analytics])
</body>
</html>
