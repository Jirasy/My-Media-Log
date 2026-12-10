@extends('layouts.app')

@section('title', 'My Media Log — Koleksi Pribadi')

@section('content')
    <!-- Notifikasi -->
    @if (session('success'))
        <div class="mb-6 flex items-center justify-between px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white font-bold">&times;</button>
        </div>
    @endif

    <!-- Header & Stats Ringkas -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Watchlist & Game Log</h1>
            <p class="text-slate-400 text-sm mt-1">Total <span class="text-white font-semibold">{{ $items->count() }}</span> judul tersimpan di database lokal.</p>
        </div>

        <!-- Search Box JS -->
        <div class="relative w-full sm:w-64">
            <input type="text" id="searchInput" placeholder="Cari judul..."
                   class="w-full pl-3.5 pr-4 py-2 bg-slate-900 border border-slate-800 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 transition">
        </div>
    </div>

    <!-- Filter Pills -->
    <div class="flex flex-wrap gap-2 mb-6" id="filterPills">
        <button data-filter="all" class="filter-btn active px-4 py-1.5 rounded-full text-xs font-semibold bg-indigo-600 text-white transition">Semua</button>
        <button data-filter="film" class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-900 text-slate-400 hover:text-white border border-slate-800 transition">🎬 Film</button>
        <button data-filter="anime" class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-900 text-slate-400 hover:text-white border border-slate-800 transition">⛩️ Anime</button>
        <button data-filter="game" class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-900 text-slate-400 hover:text-white border border-slate-800 transition">🎮 Game</button>
    </div>

    <!-- Grid Cards -->
    <div id="mediaGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($items as $item)
            @php
                $catStyle = match($item->category) {
                    'film'  => 'bg-sky-500/10 text-sky-400 border-sky-500/20',
                    'anime' => 'bg-pink-500/10 text-pink-400 border-pink-500/20',
                    'game'  => 'bg-violet-500/10 text-violet-400 border-violet-500/20',
                    default => 'bg-slate-800 text-slate-300',
                };

                $statusLabel = match($item->status) {
                    'wishlist'  => ['Wishlist', 'text-amber-400 bg-amber-500/10'],
                    'watching'  => ['Sedang Diikuti', 'text-blue-400 bg-blue-500/10'],
                    'completed' => ['Selesai', 'text-emerald-400 bg-emerald-500/10'],
                    default     => [$item->status, 'text-slate-400 bg-slate-800'],
                };
            @endphp

            <div class="media-card group flex flex-col justify-between bg-slate-900/70 hover:bg-slate-900 border border-slate-800/90 hover:border-indigo-500/50 rounded-2xl p-5 transition duration-200"
                 data-category="{{ $item->category }}"
                 data-title="{{ strtolower($item->title) }}">

                <div>
                    <!-- Top Badges -->
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold uppercase tracking-wider border {{ $catStyle }}">
                            {{ $item->category }}
                        </span>

                        @if ($item->rating)
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-amber-400">
                                ★ {{ $item->rating }}<span class="text-slate-500 font-normal">/10</span>
                            </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h2 class="text-lg font-bold text-white group-hover:text-indigo-300 transition line-clamp-2">
                        {{ $item->title }}
                    </h2>

                    <!-- Status Badge -->
                    <div class="mt-2">
                        <span class="inline-block px-2 py-0.5 rounded text-xs font-medium {{ $statusLabel[1] }}">
                            • {{ $statusLabel[0] }}
                        </span>
                    </div>

                    <!-- Notes -->
                    @if ($item->notes)
                        <p class="mt-3 text-sm text-slate-400 line-clamp-3 leading-relaxed">
                            "{{ $item->notes }}"
                        </p>
                    @endif
                </div>

                <!-- Card Footer Actions -->
                <div class="mt-5 pt-3.5 border-t border-slate-800/80 flex items-center justify-between text-xs">
                    <span class="text-slate-500">{{ $item->created_at->diffForHumans() }}</span>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('media.edit', $item) }}" class="text-slate-300 hover:text-indigo-400 font-medium transition">
                            Edit
                        </a>

                        <form action="{{ route('media.destroy', $item) }}" method="POST" class="delete-form inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-rose-400 font-medium transition cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 border border-dashed border-slate-800 rounded-2xl">
                <p class="text-slate-400 text-sm">Belum ada koleksi yang dicatat.</p>
                <a href="{{ route('media.create') }}" class="inline-block mt-3 text-indigo-400 hover:text-indigo-300 text-sm font-semibold">
                    + Tambah judul pertama sekarang
                </a>
            </div>
        @endforelse
    </div>

    <script>
        let activeCategory = 'all';
        const searchInput = document.getElementById('searchInput');
        const cards = document.querySelectorAll('.media-card');

        function filterCards() {
            const keyword = searchInput.value.toLowerCase().trim();
            cards.forEach(card => {
                const cat = card.dataset.category;
                const title = card.dataset.title;
                const matchCat = (activeCategory === 'all' || cat === activeCategory);
                const matchText = title.includes(keyword);
                card.style.display = (matchCat && matchText) ? '' : 'none';
            });
        }

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.filter-btn').forEach(b => {
                    b.classList.remove('bg-indigo-600', 'text-white');
                    b.classList.add('bg-slate-900', 'text-slate-400', 'border', 'border-slate-800');
                });
                this.classList.remove('bg-slate-900', 'text-slate-400', 'border', 'border-slate-800');
                this.classList.add('bg-indigo-600', 'text-white');

                activeCategory = this.dataset.filter;
                filterCards();
            });
        });

        searchInput.addEventListener('input', filterCards);

        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                if (!confirm('Yakin mau menghapus judul ini dari log?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endsection
