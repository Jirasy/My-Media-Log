<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Media</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; padding: 0 16px; }
        .field { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { padding: 10px 16px; background: #16a34a; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        a { margin-left: 10px; color: #555; text-decoration: none; }
        .error { color: #dc2626; font-size: 13px; margin-top: 4px; }
    </style>
</head>
<body>
    <h1>Tambah Film / Anime / Game</h1>

    <form action="{{ route('media.store') }}" method="POST">
        @csrf

        <div class="field">
            <label for="title">Judul</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
            @error('title') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                <option value="film" {{ old('category') == 'film' ? 'selected' : '' }}>Film</option>
                <option value="anime" {{ old('category') == 'anime' ? 'selected' : '' }}>Anime</option>
                <option value="game" {{ old('category') == 'game' ? 'selected' : '' }}>Game</option>
            </select>
        </div>

        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="wishlist" {{ old('status') == 'wishlist' ? 'selected' : '' }}>Wishlist</option>
                <option value="watching" {{ old('status') == 'watching' ? 'selected' : '' }}>Sedang Diikuti</option>
                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="field">
            <label for="rating">Rating (1–10, opsional)</label>
            <input type="number" id="rating" name="rating" min="1" max="10" value="{{ old('rating') }}">
        </div>

        <div class="field">
            <label for="notes">Catatan (opsional)</label>
            <textarea id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('media.index') }}">Kembali</a>
    </form>

    @extends('layouts.app')

@section('title', 'Tambah Log Baru')

@section('content')
<div class="max-w-lg mx-auto bg-slate-900/80 border border-slate-800 rounded-2xl p-6 sm:p-8">
    <h1 class="text-xl font-bold text-white mb-1">Tambah Log Baru</h1>
    <p class="text-sm text-slate-400 mb-6">Catat film, anime, atau game pilihanmu.</p>

    <form action="{{ route('media.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Judul</label>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Interstellar / Elden Ring"
                   class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-sm text-white focus:outline-none focus:border-indigo-500">
            @error('title') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Kategori</label>
                <select name="category" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-sm text-white focus:outline-none focus:border-indigo-500">
                    <option value="film" {{ old('category') == 'film' ? 'selected' : '' }}>Film</option>
                    <option value="anime" {{ old('category') == 'anime' ? 'selected' : '' }}>Anime</option>
                    <option value="game" {{ old('category') == 'game' ? 'selected' : '' }}>Game</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Status</label>
                <select name="status" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-sm text-white focus:outline-none focus:border-indigo-500">
                    <option value="wishlist" {{ old('status') == 'wishlist' ? 'selected' : '' }}>Wishlist</option>
                    <option value="watching" {{ old('status') == 'watching' ? 'selected' : '' }}>Sedang Diikuti</option>
                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Rating (1–10)</label>
            <input type="number" name="rating" min="1" max="10" value="{{ old('rating') }}" placeholder="Opsional"
                   class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-sm text-white focus:outline-none focus:border-indigo-500">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Catatan / Review Singkat</label>
            <textarea name="notes" rows="3" placeholder="Tulis kesanmu di sini..."
                      class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-sm text-white focus:outline-none focus:border-indigo-500">{{ old('notes') }}</textarea>
        </div>

        <div class="pt-3 flex items-center gap-3">
            <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl transition cursor-pointer">
                Simpan Log
            </button>
            <a href="{{ route('media.index') }}" class="px-4 py-2.5 text-sm text-slate-400 hover:text-white transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
</body>
</html>