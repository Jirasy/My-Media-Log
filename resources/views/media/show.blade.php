@extends('layouts.app')

@section('title', $media->title)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-[#12161c] border border-[#232a36] p-6">
        <p class="font-mono-meta text-xs uppercase tracking-widest text-[#8b95a5] mb-1">
            {{ $media->category }} // {{ $media->status }}
        </p>
        <h1 class="text-2xl font-bold text-[#eceff4]">{{ $media->title }}</h1>
        @if ($media->rating)
            <p class="font-mono-meta text-xs text-[#eceff4] mt-2">Skor: {{ $media->rating }}/10</p>
        @endif
        @if ($media->notes)
            <p class="text-sm text-[#8b95a5] mt-3">{{ $media->notes }}</p>
        @endif
        <div class="mt-4 pt-4 border-t border-[#232a36] flex gap-4 font-mono-meta text-xs">
            <a href="{{ route('media.index') }}" class="action-link-khas text-[#8b95a5] hover:text-[#eceff4]">Kembali</a>
            <a href="{{ route('media.edit', $media) }}" class="action-link-khas text-[#eceff4]">Edit Data</a>
        </div>
    </div>

    <div class="bg-[#12161c] border border-[#232a36] p-6">
        <h2 class="font-mono-meta text-xs uppercase tracking-widest text-[#8b95a5] mb-4">
            Tambah Riwayat Sesi
        </h2>
        <form action="{{ route('media.logs.store', $media) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block font-mono-meta text-xs uppercase text-[#8b95a5] mb-1">Progress</label>
                <input type="text" name="progress_label" required placeholder="Contoh: Eps 1-6 / 4 jam"
                       class="w-full px-3 py-2 bg-[#0b0d10] border border-[#232a36] text-sm text-[#eceff4]">
            </div>
            <div>
                <label class="block font-mono-meta text-xs uppercase text-[#8b95a5] mb-1">Tanggal</label>
                <input type="date" name="logged_at" value="{{ date('Y-m-d') }}" required
                       class="w-full px-3 py-2 bg-[#0b0d10] border border-[#232a36] text-sm text-[#eceff4]">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-mono-meta text-xs uppercase text-[#8b95a5] mb-1">Catatan Sesi</label>
                <input type="text" name="notes" placeholder="Opsional"
                       class="w-full px-3 py-2 bg-[#0b0d10] border border-[#232a36] text-sm text-[#eceff4]">
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="font-mono-meta text-xs uppercase px-4 py-2 border border-[#eceff4] bg-[#eceff4] text-[#0b0d10] font-semibold cursor-pointer">
                    Catat Sesi
                </button>
            </div>
        </form>
    </div>

    <div class="space-y-3">
        <h2 class="font-mono-meta text-xs uppercase tracking-widest text-[#8b95a5]">
            Riwayat ({{ $media->logs->count() }})
        </h2>
        @forelse ($media->logs as $log)
            <div class="bg-[#12161c] border border-[#232a36] p-4">
                <div class="flex justify-between font-mono-meta text-xs text-[#8b95a5]">
                    <span class="text-[#eceff4] font-semibold">{{ $log->progress_label }}</span>
                    <span>{{ $log->logged_at->format('d M Y') }}</span>
                </div>
                @if ($log->notes)
                    <p class="text-sm text-[#8b95a5] mt-2">{{ $log->notes }}</p>
                @endif
                <form action="{{ route('media.logs.destroy', $log) }}" method="POST" class="delete-form mt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="action-link-khas font-mono-meta text-xs text-rose-400 cursor-pointer">
                        Hapus sesi
                    </button>
                </form>
            </div>
        @empty
            <p class="text-sm text-[#8b95a5]">Belum ada catatan sesi untuk item ini.</p>
        @endforelse
    </div>
</div>
@endsection