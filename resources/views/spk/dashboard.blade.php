@extends('layouts.app')

@section('title', 'Dashboard — SPK Motor Komuter TOPSIS')

@section('content')
<div class="space-y-9">
    <!-- Hero Card -->
    <section class="relative overflow-hidden bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6 sm:p-9 backdrop-blur-md shadow-xl shadow-black/20">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wider bg-emerald-500/12 text-emerald-300 border border-emerald-500/30 mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                Sistem Pendukung Keputusan • Metode TOPSIS
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight leading-[1.18]">
                Pemilihan Sepeda Motor Komuter Harian di Indonesia
            </h1>
            <p class="text-slate-300/90 mt-3.5 text-sm sm:text-base leading-relaxed">
                Evaluasi multikriteria terhadap <strong class="font-semibold text-white">{{ $totalMotor }} model sepeda motor</strong> resmi di Indonesia menggunakan metode <strong class="font-semibold text-emerald-400">TOPSIS</strong> berdasarkan harga OTR, efisiensi BBM, kapasitas mesin, tenaga, bobot, dan kesesuaian transmisi harian.
            </p>
        </div>

        <!-- 4 Status Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-7">
            <div class="bg-slate-950/80 border border-slate-800/90 rounded-2xl p-4 sm:p-5">
                <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Total Alternatif</p>
                <p class="text-2xl sm:text-3xl font-bold text-white mt-1.5 num-tabular">
                    {{ $totalMotor }}
                    <span class="text-xs font-normal text-slate-400 ml-0.5">Motor</span>
                </p>
            </div>
            <div class="bg-slate-950/80 border border-slate-800/90 rounded-2xl p-4 sm:p-5">
                <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Dataset Status</p>
                <p class="text-2xl sm:text-3xl font-bold mt-1.5 {{ $totalMotor > 0 ? 'text-emerald-400' : 'text-amber-400' }}">
                    {{ $totalMotor > 0 ? 'Loaded' : 'Empty' }}
                </p>
            </div>
            <div class="bg-slate-950/80 border border-slate-800/90 rounded-2xl p-4 sm:p-5">
                <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Active Method</p>
                <p class="text-2xl sm:text-3xl font-bold text-orange-400 mt-1.5 tracking-tight">TOPSIS</p>
            </div>
            <div class="bg-slate-950/80 border border-slate-800/90 rounded-2xl p-4 sm:p-5">
                <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Best Alternative</p>
                <p class="text-sm sm:text-base font-bold text-white mt-2 leading-snug line-clamp-2" title="{{ $best['motor']->alternatif ?? '-' }}">
                    {{ $best ? $best['motor']->kode . ' — ' . $best['motor']->alternatif : '-' }}
                </p>
            </div>
        </div>
    </section>

    <!-- 4-Step Decision Workflow -->
    <section class="space-y-4">
        <div class="flex items-baseline justify-between gap-4">
            <h2 class="text-lg sm:text-xl font-bold text-white tracking-tight">Decision Workflow</h2>
            <span class="text-xs text-slate-400">4 langkah evaluasi</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('dataset.index') }}"
               class="group bg-slate-900/65 hover:bg-slate-900 border border-slate-800/90 hover:border-emerald-500/50 rounded-2xl p-5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-emerald-400">01 • Load Dataset</span>
                <h3 class="text-base font-semibold text-white mt-2 leading-snug group-hover:text-emerald-300 transition">
                    Dataset &amp; Input Data
                </h3>
                <p class="text-xs sm:text-[13px] text-slate-400 mt-2 leading-relaxed">
                    Import CSV atau kelola data motor baru beserta validasi otomatis.
                </p>
            </a>

            <a href="{{ route('kriteria.index') }}"
               class="group bg-slate-900/65 hover:bg-slate-900 border border-slate-800/90 hover:border-emerald-500/50 rounded-2xl p-5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-emerald-400">02 • Configure Criteria</span>
                <h3 class="text-base font-semibold text-white mt-2 leading-snug group-hover:text-emerald-300 transition">
                    Kriteria &amp; Bobot
                </h3>
                <p class="text-xs sm:text-[13px] text-slate-400 mt-2 leading-relaxed">
                    Atur tipe Cost/Benefit dan persentase bobot 6 kriteria.
                </p>
            </a>

            <a href="{{ route('topsis.calculation') }}"
               class="group bg-slate-900/65 hover:bg-slate-900 border border-slate-800/90 hover:border-emerald-500/50 rounded-2xl p-5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-emerald-400">03 • TOPSIS Calculation</span>
                <h3 class="text-base font-semibold text-white mt-2 leading-snug group-hover:text-emerald-300 transition">
                    Learning Center
                </h3>
                <p class="text-xs sm:text-[13px] text-slate-400 mt-2 leading-relaxed">
                    Tinjau matriks keputusan, normalisasi, solusi ideal (A+/A-), dan jarak (D+/D-).
                </p>
            </a>

            <a href="{{ route('topsis.results') }}"
               class="group bg-slate-900/65 hover:bg-slate-900 border border-slate-800/90 hover:border-orange-500/50 rounded-2xl p-5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">
                <span class="text-[11px] font-mono font-semibold uppercase tracking-wider text-orange-400">04 • Review Results</span>
                <h3 class="text-base font-semibold text-white mt-2 leading-snug group-hover:text-orange-300 transition">
                    Hasil &amp; Visualisasi
                </h3>
                <p class="text-xs sm:text-[13px] text-slate-400 mt-2 leading-relaxed">
                    Lihat peringkat akhir, grafik skor preferensi, dan download CSV.
                </p>
            </a>
        </div>
    </section>
</div>
@endsection