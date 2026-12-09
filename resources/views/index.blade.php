<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Media Log</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 0 16px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
        .meta { font-size: 14px; color: #555; margin: 6px 0; }
        .alert { padding: 10px 14px; background: #dcfce7; color: #166534; border-radius: 6px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="top-bar">
        <h1>My Media Log</h1>
        <a href="{{ route('media.create') }}" class="btn">+ Tambah</a>
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @forelse ($items as $item)
        <div class="card">
            <strong>{{ $item->title }}</strong>
            <div class="meta">
                Kategori: <b>{{ strtoupper($item->category) }}</b> |
                Status: <b>{{ ucfirst($item->status) }}</b>
                @if ($item->rating)
                    | Rating: <b>{{ $item->rating }}/10</b>
                @endif
            </div>
            @if ($item->notes)
                <p>{{ $item->notes }}</p>
            @endif
        </div>
    @empty
        <p>Belum ada film, anime, atau game yang dicatat.</p>
    @endforelse
</body>
</html>