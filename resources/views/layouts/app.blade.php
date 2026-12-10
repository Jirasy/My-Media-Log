<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Media Log')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-canvas: #0b0d10;
            --bg-surface: #12161c;
            --bg-elevated: #181d26;
            --border-subtle: #232a36;
            --text-primary: #eceff4;
            --text-muted: #8b95a5;
            --accent-film: #38bdf8;
            --accent-anime: #f472b6;
            --accent-game: #a78bfa;
            --accent-primary: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-canvas);
            background-image: radial-gradient(rgba(236, 239, 244, 0.06) 1px, transparent 1px);
            background-size: 20px 20px;
            color: var(--text-primary);
        }

        .font-mono-meta {
            font-family: 'JetBrains Mono', monospace;
        }

        .media-card-khas {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-left-width: 3px;
            transition: transform 0.16s ease, border-color 0.16s ease, background-color 0.16s ease;
        }

        .media-card-khas:hover {
            background-color: var(--bg-elevated);
            transform: translateY(-2px);
        }

        .media-card-khas[data-category="film"] {
            border-left-color: var(--accent-film);
        }

        .media-card-khas[data-category="anime"] {
            border-left-color: var(--accent-anime);
        }

        .media-card-khas[data-category="game"] {
            border-left-color: var(--accent-game);
        }

        .filter-pill-khas {
            font-family: 'JetBrains Mono', monospace;
            border: 1px solid var(--border-subtle);
            background-color: var(--bg-surface);
            color: var(--text-muted);
            transition: all 0.15s ease;
        }

        .filter-pill-khas:hover {
            color: var(--text-primary);
            border-color: #3a4456;
        }

        .filter-pill-khas.is-active {
            background-color: var(--text-primary);
            color: var(--bg-canvas);
            border-color: var(--text-primary);
            font-weight: 600;
        }

        .action-link-khas {
            position: relative;
            display: inline-block;
            padding-bottom: 2px;
        }

        .action-link-khas::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 1px;
            background-color: currentColor;
            transition: width 0.18s ease;
        }

        .action-link-khas:hover::after {
            width: 100%;
        }
    </style>
</head>
<body class="min-h-screen antialiased">
    <nav class="sticky top-0 z-40 border-b border-[#232a36] bg-[#0b0d10]/85 backdrop-blur-md">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('media.index') }}" class="flex items-center gap-3">
                <span class="font-mono-meta text-xs px-2 py-1 border border-[#2f3848] text-[#eceff4] tracking-widest uppercase">
                    MML
                </span>
                <span class="font-bold text-base tracking-tight text-[#eceff4]">
                    My Media Log
                </span>
            </a>

            <a href="{{ route('media.create') }}"
               class="font-mono-meta text-xs uppercase tracking-wider px-3.5 py-2 border border-[#eceff4]/30 text-[#eceff4] hover:bg-[#eceff4] hover:text-[#0b0d10] transition">
                + Entri Baru
            </a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
        @yield('content')
    </main>
</body>
</html>