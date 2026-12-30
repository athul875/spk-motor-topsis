<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Motor Komuter — Metode TOPSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen font-sans antialiased">

    <!-- Floating Pill Top Navigation -->
    <header class="sticky top-4 z-50 max-w-6xl mx-auto px-4">
        <nav class="bg-slate-900/80 backdrop-blur-md border border-slate-800 rounded-full px-6 py-3 flex flex-wrap items-center justify-between shadow-xl">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-emerald-400 tracking-tight">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                <span>SPK MotorKomuter</span>
            </a>

            <div class="flex flex-wrap items-center gap-1 sm:gap-2 text-xs sm:text-sm">
                <a href="{{ route('dashboard') }}"
                   class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('dashboard') ? 'bg-emerald-500 text-slate-950 font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                    Dashboard
                </a>
                <a href="{{ route('dataset.index') }}"
                   class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('dataset.*') ? 'bg-emerald-500 text-slate-950 font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                    Dataset & Input
                </a>
                <a href="{{ route('kriteria.index') }}"
                   class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('kriteria.*') ? 'bg-emerald-500 text-slate-950 font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                    Kriteria & Bobot
                </a>
                <a href="{{ route('topsis.calculation') }}"
                   class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('topsis.calculation') ? 'bg-emerald-500 text-slate-950 font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                    Proses TOPSIS
                </a>
                <a href="{{ route('topsis.results') }}"
                   class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('topsis.results') ? 'bg-orange-500 text-white font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                    Hasil & Ranking
                </a>
            </div>
        </nav>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-rose-500/15 border border-rose-500/40 text-rose-300 px-4 py-3 rounded-xl text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>