@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Hero Card -->
    <div class="bg-slate-900/70 border border-slate-800 rounded-3xl p-8 backdrop-blur-md">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 mb-3">
            Sistem Pendukung Keputusan • Metode TOPSIS
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-white leading-tight">
            Pemilihan Sepeda Motor Komuter Harian di Indonesia
        </h1>
        <p class="text-slate-400 mt-2 max-w-3xl text-sm">
            Evaluasi multikriteria terhadap <strong class="text-slate-200">{{ $totalMotor }} model sepeda motor</strong> resmi di Indonesia menggunakan metode <strong class="text-emerald-400">TOPSIS</strong> berdasarkan harga OTR, efisiensi BBM, kapasitas mesin, tenaga, bobot, dan kesesuaian transmisi harian.
        </p>

        <!-- 4 Status Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
            <div class="bg-slate-950/80 border border-slate-800 rounded-2xl p-4">
                <p class="text-xs text-slate-400">Total Alternatif</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $totalMotor }} <span class="text-xs font-normal text-slate-400">Motor</span></p>
            </div>
            <div class="bg-slate-950/80 border border-slate-800 rounded-2xl p-4">
                <p class="text-xs text-slate-400">Dataset Status</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1">{{ $totalMotor > 0 ? 'Loaded' : 'Empty' }}</p>
            </div>
            <div class="bg-slate-950/80 border border-slate-800 rounded-2xl p-4">
                <p class="text-xs text-slate-400">Active Method</p>
                <p class="text-2xl font-bold text-orange-400 mt-1">TOPSIS</p>
            </div>
            <div class="bg-slate-950/80 border border-slate-800 rounded-2xl p-4">
                <p class="text-xs text-slate-400">Best Alternative</p>
                <p class="text-base font-bold text-white mt-1 truncate" title="{{ $best['motor']->alternatif ?? '-' }}">
                    {{ $best ? $best['motor']->kode . ' — ' . $best['motor']->alternatif : '-' }}
                </p>
            </div>
        </div>
    </div>

    <!-- 4-Step Decision Workflow -->
    <div>
        <h2 class="text-lg font-semibold text-white mb-4">Decision Workflow</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('dataset.index') }}" class="group bg-slate-900/60 hover:bg-slate-900 border border-slate-800 hover:border-emerald-500/50 rounded-2xl p-5 transition">
                <span class="text-xs font-bold text-emerald-400">1. LOAD DATASET</span>
                <h3 class="text-base font-semibold text-white mt-1 group-hover:text-emerald-300">Dataset & Input Data</h3>
                <p class="text-xs text-slate-400 mt-2">Import CSV atau kelola data motor baru beserta validasi otomatis.</p>
            </a>
            <a href="{{ route('kriteria.index') }}" class="group bg-slate-900/60 hover:bg-slate-900 border border-slate-800 hover:border-emerald-500/50 rounded-2xl p-5 transition">
                <span class="text-xs font-bold text-emerald-400">2. CONFIGURE CRITERIA</span>
                <h3 class="text-base font-semibold text-white mt-1 group-hover:text-emerald-300">Kriteria & Bobot</h3>
                <p class="text-xs text-slate-400 mt-2">Atur tipe Cost/Benefit dan persentase bobot 6 kriteria.</p>
            </a>
            <a href="{{ route('topsis.calculation') }}" class="group bg-slate-900/60 hover:bg-slate-900 border border-slate-800 hover:border-emerald-500/50 rounded-2xl p-5 transition">
                <span class="text-xs font-bold text-emerald-400">3. TOPSIS CALCULATION</span>
                <h3 class="text-base font-semibold text-white mt-1 group-hover:text-emerald-300">Learning Center</h3>
                <p class="text-xs text-slate-400 mt-2">Tinjau matriks keputusan, normalisasi, solusi ideal (A+/A-), dan jarak (D+/D-).</p>
            </a>
            <a href="{{ route('topsis.results') }}" class="group bg-slate-900/60 hover:bg-slate-900 border border-slate-800 hover:border-orange-500/50 rounded-2xl p-5 transition">
                <span class="text-xs font-bold text-orange-400">4. REVIEW RESULTS</span>
                <h3 class="text-base font-semibold text-white mt-1 group-hover:text-orange-300">Hasil & Visualisasi</h3>
                <p class="text-xs text-slate-400 mt-2">Lihat peringkat akhir, grafik skor preferensi, dan download CSV.</p>
            </a>
        </div>
    </div>
</div>
@endsection