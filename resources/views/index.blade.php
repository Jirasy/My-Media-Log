<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Media Log</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 0 16px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .toolbar { display: flex; gap: 10px; margin-bottom: 18px; }
        select { padding: 7px 10px; border-radius: 6px; border: 1px solid #ccc; }
        .btn { padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; border: none; cursor: pointer; font-size: 13px; }
        .btn-edit { background: #eab308; color: #111; }
        .btn-del { background: #dc2626; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
        .meta { font-size: 14px; color: #555; margin: 6px 0; }
        .actions { margin-top: 10px; display: flex; gap: 8px; align-items: center; }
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

    <div class="toolbar">
        <label for="categoryFilter" style="align-self: center;">Filter Kategori:</label>
        <select id="categoryFilter">
            <option value="all">Semua</option>
            <option value="film">Film</option>
            <option value="anime">Anime</option>
            <option value="game">Game</option>
        </select>
    </div>

    <div id="mediaList">
        @forelse ($items as $item)
            <div class="card media-card" data-category="{{ $item->category }}">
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

                <div class="actions">
                    <a href="{{ route('media.edit', $item) }}" class="btn btn-edit">Edit</a>

                    <form action="{{ route('media.destroy', $item) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-del">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p>Belum ada film, anime, atau game yang dicatat.</p>
        @endforelse
    </div>

    <script>
        document.getElementById('categoryFilter').addEventListener('change', function () {
            const selected = this.value;
            document.querySelectorAll('.media-card').forEach(card => {
                const cat = card.getAttribute('data-category');
                card.style.display = (selected === 'all' || cat === selected) ? '' : 'none';
            });
        });

        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                if (!confirm('Yakin mau menghapus item ini?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>