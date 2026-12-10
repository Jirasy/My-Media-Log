@extends('layouts.app')

@section('title', 'Edit Entri')

@section('content')
<div class="max-w-lg mx-auto bg-[#12161c] border border-[#232a36] p-6 sm:p-8">
    <p class="font-mono-meta text-xs uppercase tracking-widest text-[#8b95a5] mb-1">
        Perbarui Data // Lokal
    </p>
    <h1 class="text-xl font-bold text-[#eceff4] mb-1">Edit Entri</h1>
    <p class="text-sm text-[#8b95a5] mb-6">Perbarui status, skor, atau catatan untuk entri ini.</p>

    <form action="{{ route('media.update', $media) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block font-mono-meta text-xs uppercase tracking-wider text-[#8b95a5] mb-1.5">Judul</label>
            <input type="text" id="title" name="title" value="{{ old('title', $media->title) }}" required
                   class="w-full px-3.5 py-2.5 bg-[#0b0d10] border border-[#232a36] text-sm text-[#eceff4] focus:outline-none focus:border-[#8b95a5]">
            @error('title') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="category" class="block font-mono-meta text-xs uppercase tracking-wider text-[#8b95a5] mb-1.5">Kategori</label>
                <select id="category" name="category"
                        class="w-full px-3.5 py-2.5 bg-[#0b0d10] border border-[#232a36] text-sm text-[#eceff4] focus:outline-none focus:border-[#8b95a5]">
                    <option value="film" {{ old('category', $media->category) == 'film' ? 'selected' : '' }}>Film</option>
                    <option value="anime" {{ old('category', $media->category) == 'anime' ? 'selected' : '' }}>Anime</option>
                    <option value="game" {{ old('category', $media->category) == 'game' ? 'selected' : '' }}>Game</option>
                </select>
            </div>

            <div>
                <label for="status" class="block font-mono-meta text-xs uppercase tracking-wider text-[#8b95a5] mb-1.5">Status</label>
                <select id="status" name="status"
                        class="w-full px-3.5 py-2.5 bg-[#0b0d10] border border-[#232a36] text-sm text-[#eceff4] focus:outline-none focus:border-[#8b95a5]">
                    <option value="wishlist" {{ old('status', $media->status) == 'wishlist' ? 'selected' : '' }}>Wishlist</option>
                    <option value="watching" {{ old('status', $media->status) == 'watching' ? 'selected' : '' }}>Sedang Diikuti</option>
                    <option value="completed" {{ old('status', $media->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
        </div>

        <div>
            <label for="rating" class="block font-mono-meta text-xs uppercase tracking-wider text-[#8b95a5] mb-1.5">Skor (1–10)</label>
            <input type="number" id="rating" name="rating" min="1" max="10" value="{{ old('rating', $media->rating) }}" placeholder="Opsional"
                   class="w-full px-3.5 py-2.5 bg-[#0b0d10] border border-[#232a36] text-sm text-[#eceff4] placeholder-[#8b95a5] focus:outline-none focus:border-[#8b95a5]">
        </div>

        <div>
            <label for="notes" class="block font-mono-meta text-xs uppercase tracking-wider text-[#8b95a5] mb-1.5">Catatan</label>
            <textarea id="notes" name="notes" rows="3" placeholder="Opsional"
                      class="w-full px-3.5 py-2.5 bg-[#0b0d10] border border-[#232a36] text-sm text-[#eceff4] placeholder-[#8b95a5] focus:outline-none focus:border-[#8b95a5]">{{ old('notes', $media->notes) }}</textarea>
        </div>

        <div class="pt-3 flex items-center gap-4">
            <button type="submit" class="font-mono-meta text-xs uppercase tracking-wider px-4 py-2.5 border border-[#eceff4] bg-[#eceff4] text-[#0b0d10] font-semibold hover:bg-transparent hover:text-[#eceff4] transition cursor-pointer">
                Simpan Perubahan
            </button>
            <a href="{{ route('media.index') }}" class="action-link-khas font-mono-meta text-xs uppercase text-[#8b95a5] hover:text-[#eceff4]">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection