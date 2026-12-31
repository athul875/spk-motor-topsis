<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK Motor Komuter — Metode TOPSIS')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                },
            },
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @layer base {
            body {
                font-feature-settings: "cv02", "cv03", "cv04", "cv11";
            }
            .num-tabular {
                font-variant-numeric: tabular-nums;
            }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen font-sans antialiased selection:bg-emerald-500/30 selection:text-emerald-200">

    <!-- Floating Pill Top Navigation -->
    <header class="sticky top-5 z-50 max-w-6xl mx-auto mb-7 px-4 sm:px-6">
        <nav aria-label="Navigasi Utama"
             class="bg-slate-900/85 backdrop-blur-md border border-slate-800/90 rounded-full px-4 sm:px-6 py-2.5 flex items-center justify-between gap-4 shadow-2xl shadow-black/40">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2.5 font-bold text-sm sm:text-base tracking-tight text-white shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 rounded-full px-1">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 ring-4 ring-emerald-400/20"></span>
                <span>SPK <span class="text-emerald-400">MotorKomuter</span></span>
            </a>

            <div class="flex items-center gap-1 sm:gap-1.5 overflow-x-auto no-scrollbar py-0.5 text-xs sm:text-[13px]">
                <a href="{{ route('dashboard') }}"
                   class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 {{ request()->routeIs('dashboard') ? 'bg-emerald-500 text-slate-950 font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    Dashboard
                </a>
                <a href="{{ route('dataset.index') }}"
                   class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 {{ request()->routeIs('dataset.*') ? 'bg-emerald-500 text-slate-950 font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    Dataset &amp; Input
                </a>
                <a href="{{ route('kriteria.index') }}"
                   class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 {{ request()->routeIs('kriteria.*') ? 'bg-emerald-500 text-slate-950 font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    Kriteria &amp; Bobot
                </a>
                <a href="{{ route('topsis.calculation') }}"
                   class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 {{ request()->routeIs('topsis.calculation') ? 'bg-emerald-500 text-slate-950 font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    Proses TOPSIS
                </a>
                <a href="{{ route('topsis.results') }}"
                   class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400 {{ request()->routeIs('topsis.results') ? 'bg-orange-500 text-white font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/80' }}">
                    Hasil &amp; Ranking
                </a>
            </div>
        </nav>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 pt-7 pb-14">
        @if(session('success'))
            <div role="status"
                 class="mb-7 flex items-start gap-3 bg-emerald-500/12 border border-emerald-500/35 text-emerald-200 px-4 py-3.5 rounded-2xl text-sm leading-relaxed">
                <span class="mt-1.5 w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div role="alert"
                 class="mb-7 bg-rose-500/12 border border-rose-500/35 text-rose-200 px-4 py-3.5 rounded-2xl text-xs sm:text-sm leading-relaxed">
                <p class="font-semibold text-rose-300 mb-1">Periksa kembali inputan kamu:</p>
                <ul class="list-disc list-inside space-y-0.5 text-rose-200/90">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>