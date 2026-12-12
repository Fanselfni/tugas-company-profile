<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Berita</title>
    <style>
        body { font: 11px DejaVu Sans, sans-serif; color: #17213d; }
        h1 { font-size: 23px; margin: 5px 0 8px; }
        .meta { color: #475569; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        thead { display: table-header-group; }
        th, td { padding: 8px; border: 1px solid #d4dbea; text-align: left; vertical-align: top; word-wrap: break-word; }
        th { background: #10265e; color: #fff; }
    </style>
</head>
<body>
    <strong>COREVISION SYSTEMS</strong>
    <h1>Laporan Berita</h1>
    <p class="meta">Dicetak: {{ now()->format('d/m/Y') }} &nbsp;·&nbsp; Total: {{ $records->count() }} berita</p>
    <table>
        <thead><tr><th style="width: 6%">No.</th><th>Judul</th><th style="width: 22%">Penulis</th><th style="width: 19%">Tanggal terbit</th></tr></thead>
        <tbody>
            @forelse ($records as $record)
                <tr><td>{{ $loop->iteration }}</td><td>{{ $record->title }}</td><td>{{ $record->author ?: '—' }}</td><td>{{ $record->published_at ?: '—' }}</td></tr>
            @empty
                <tr><td colspan="4">Belum ada data berita.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
