<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Media</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; padding: 0 16px; }
        .field { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { padding: 10px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        a { margin-left: 10px; color: #555; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Edit Film / Anime / Game</h1>

    <form action="{{ route('media.update', $media) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="title">Judul</label>
            <input type="text" id="title" name="title" value="{{ old('title', $media->title) }}" required>
        </div>

        <div class="field">
            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                <option value="film" {{ old('category', $media->category) == 'film' ? 'selected' : '' }}>Film</option>
                <option value="anime" {{ old('category', $media->category) == 'anime' ? 'selected' : '' }}>Anime</option>
                <option value="game" {{ old('category', $media->category) == 'game' ? 'selected' : '' }}>Game</option>
            </select>
        </div>

        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="wishlist" {{ old('status', $media->status) == 'wishlist' ? 'selected' : '' }}>Wishlist</option>
                <option value="watching" {{ old('status', $media->status) == 'watching' ? 'selected' : '' }}>Sedang Diikuti</option>
                <option value="completed" {{ old('status', $media->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="field">
            <label for="rating">Rating (1–10, opsional)</label>
            <input type="number" id="rating" name="rating" min="1" max="10" value="{{ old('rating', $media->rating) }}">
        </div>

        <div class="field">
            <label for="notes">Catatan (opsional)</label>
            <textarea id="notes" name="notes" rows="3">{{ old('notes', $media->notes) }}</textarea>
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('media.index') }}">Batal</a>
    </form>
</body>
</html>