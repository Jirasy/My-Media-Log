@extends('layouts.app')

@section('title', 'My Media Log')

@section('content')
    @if (session('success'))
        <div class="mb-6 flex items-center justify-between px-4 py-3 border border-emerald-500/30 bg-emerald-950/30 text-emerald-200 text-sm">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="font-mono-meta text-xs uppercase text-emerald-300 hover:text-white">
                Tutup
            </button>
        </div>
    @endif

    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#232a36] pb-6">
        <div>
            <p class="font-mono-meta text-xs uppercase tracking-widest text-[#8b95a5] mb-1">
                Arsip Pribadi // Lokal
            </p>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#eceff4]">
                Daftar Media
            </h1>
            <p class="text-sm text-[#8b95a5] mt-1">
                Tersimpan <span class="font-mono-meta text-[#eceff4]">{{ $items->count() }}</span> entri.
            </p>
        </div>

        <div class="w-full sm:w-64">
            <input type="text" id="searchInput" placeholder="Cari judul..."
                   class="w-full px-3.5 py-2 bg-[#12161c] border border-[#232a36] text-sm text-[#eceff4] placeholder-[#8b95a5] focus:outline-none focus:border-[#8b95a5]">
        </div>
    </div>

    <div class="flex flex-wrap gap-2 mb-6" id="filterPills">
        <button type="button" data-filter="all" class="filter-pill-khas is-active px-3.5 py-1.5 text-xs uppercase tracking-wider">
            Semua
        </button>
        <button type="button" data-filter="film" class="filter-pill-khas px-3.5 py-1.5 text-xs uppercase tracking-wider">
            Film
        </button>
        <button type="button" data-filter="anime" class="filter-pill-khas px-3.5 py-1.5 text-xs uppercase tracking-wider">
            Anime
        </button>
        <button type="button" data-filter="game" class="filter-pill-khas px-3.5 py-1.5 text-xs uppercase tracking-wider">
            Game
        </button>
    </div>

    <div class="flex flex-wrap gap-2 mb-6" id="statusFilterPills">
        <button type="button" data-status="all" class="status-pill-khas filter-pill-khas is-active px-3.5 py-1.5 text-xs uppercase tracking-wider">
            Semua Status
        </button>
        <button type="button" data-status="wishlist" class="status-pill-khas filter-pill-khas px-3.5 py-1.5 text-xs uppercase tracking-wider">
            Wishlist
        </button>
        <button type="button" data-status="watching" class="status-pill-khas filter-pill-khas px-3.5 py-1.5 text-xs uppercase tracking-wider">
            Sedang Diikuti
        </button>
        <button type="button" data-status="completed" class="status-pill-khas filter-pill-khas px-3.5 py-1.5 text-xs uppercase tracking-wider">
            Selesai
        </button>
    </div>

    <div id="mediaGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($items as $item)
            @php
                $statusText = match($item->status) {
                    'wishlist'  => 'Wishlist',
                    'watching'  => 'Sedang Diikuti',
                    'completed' => 'Selesai',
                    default     => $item->status,
                };
            @endphp

            <article class="media-card-khas flex flex-col justify-between p-5"
                     data-category="{{ $item->category }}"
                     data-status="{{ $item->status }}"
                     data-title="{{ strtolower($item->title) }}">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3 font-mono-meta text-[11px] uppercase tracking-wider">
                        <span class="text-[#8b95a5]">{{ $item->category }}</span>
                        @if ($item->rating)
                            <span class="text-[#eceff4]">{{ $item->rating }}/10</span>
                        @endif
                    </div>

                    <h2 class="text-lg font-bold text-[#eceff4] leading-snug">
                        {{ $item->title }}
                    </h2>

                    <p class="font-mono-meta text-xs text-[#8b95a5] mt-2">
                        Status: <span class="text-[#eceff4]">{{ $statusText }}</span>
                    </p>

                    @if ($item->notes)
                        <p class="mt-3 text-sm text-[#8b95a5] leading-relaxed">
                            {{ $item->notes }}
                        </p>
                    @endif
                </div>

                <div class="mt-5 pt-3 border-t border-[#232a36] flex items-center justify-between text-xs">
                    <span class="font-mono-meta text-[11px] text-[#8b95a5]">
                        {{ $item->created_at->diffForHumans() }}
                    </span>

                    <div class="flex items-center gap-4 font-mono-meta text-xs">
                        <a href="{{ route('media.edit', $item) }}" class="action-link-khas text-[#eceff4]">
                            Edit
                        </a>

                        <form action="{{ route('media.destroy', $item) }}" method="POST" class="delete-form inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-link-khas text-rose-400 cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full text-center py-14 border border-dashed border-[#232a36]">
                <p class="text-sm text-[#8b95a5]">Belum ada entri tersimpan.</p>
                <a href="{{ route('media.create') }}" class="action-link-khas inline-block mt-3 font-mono-meta text-xs uppercase text-[#eceff4]">
                    + Tambah entri pertama
                </a>
            </div>
        @endforelse
    </div>

    <script>
        let activeCategory = 'all';
        let activeStatus = 'all';
        const searchInput = document.getElementById('searchInput');
        const cards = document.querySelectorAll('.media-card-khas');

        function filterCards() {
            const keyword = searchInput.value.toLowerCase().trim();
            cards.forEach(card => {
                const cat = card.dataset.category;
                const status = card.dataset.status;
                const title = card.dataset.title;
                const matchCat = (activeCategory === 'all' || cat === activeCategory);
                const matchStatus = (activeStatus === 'all' || status === activeStatus);
                const matchText = title.includes(keyword);
                card.style.display = (matchCat && matchStatus && matchText) ? '' : 'none';
            });
        }

        document.querySelectorAll('.filter-pill-khas[data-filter]').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.filter-pill-khas[data-filter]').forEach(b => b.classList.remove('is-active'));
                this.classList.add('is-active');
                activeCategory = this.dataset.filter;
                filterCards();
            });
        });

        document.querySelectorAll('.status-pill-khas').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.status-pill-khas').forEach(b => b.classList.remove('is-active'));
                this.classList.add('is-active');
                activeStatus = this.dataset.status;
                filterCards();
            });
        });

        searchInput.addEventListener('input', filterCards);

        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                if (!confirm('Hapus entri ini secara permanen?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endsection