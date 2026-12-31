@extends('layouts.app')

@section('title', 'Hasil & Ranking — SPK Motor Komuter TOPSIS')

@section('content')
@php
    $best = $results[0] ?? null;
    $top10Safe = $top10 ?? array_slice($results ?? [], 0, 10);
@endphp

<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-wrap items-end justify-between gap-4 pb-5 border-b border-slate-800/90">
        <div>
            <p class="text-[11px] font-mono uppercase tracking-wider text-orange-400 font-semibold">Step 4 • Final Output</p>
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight mt-1">Results &amp; Final Ranking</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1 leading-relaxed">
                Ringkasan alternatif terbaik, visualisasi skor preferensi ($V_i$), dan tabel peringkat lengkap.
            </p>
        </div>

        <a href="{{ route('topsis.export') }}"
           class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-xs sm:text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
            Download Hasil (.CSV)
        </a>
    </div>

    @if($best)
        <!-- KPI Bento Row -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5 num-tabular">
            <div class="bg-slate-900/75 border border-slate-800/90 rounded-3xl p-5 sm:p-6">
                <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Method</p>
                <p class="text-2xl sm:text-3xl font-bold text-white mt-2 tracking-tight">TOPSIS</p>
                <p class="text-xs text-slate-400 mt-1.5">{{ count($results ?? []) }} alternatif dievaluasi</p>
            </div>

            <div class="bg-slate-900/75 border border-emerald-500/40 rounded-3xl p-5 sm:p-6">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-400">Best Alternative (Rank #1)</p>
                <p class="text-lg sm:text-xl font-bold text-white mt-2 leading-snug">
                    {{ $best['motor']->kode }} — {{ $best['motor']->alternatif }}
                </p>
                <p class="text-xs text-slate-400 mt-1.5 font-mono">
                    Rp {{ $best['motor']->harga_otr }} Jt • {{ $best['motor']->konsumsi_bbm }} km/L • {{ $best['motor']->tenaga }} HP
                </p>
            </div>

            <div class="bg-slate-900/75 border border-slate-800/90 rounded-3xl p-5 sm:p-6">
                <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Best Score (Vi)</p>
                <p class="text-2xl sm:text-3xl font-bold text-orange-400 mt-2 font-mono">
                    {{ number_format((float) $best['skor'], 4) }}
                </p>
                <p class="text-xs text-slate-400 mt-1.5 font-mono">
                    D+ = {{ number_format((float) $best['d_plus'], 4) }} | D- = {{ number_format((float) $best['d_minus'], 4) }}
                </p>
            </div>
        </div>
    @endif

    <!-- Chart Section -->
    <section class="bg-slate-900/80 border border-slate-800/90 rounded-3xl p-6 sm:p-7">
        <div class="flex flex-wrap items-baseline justify-between gap-2 mb-5">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-white tracking-tight">Alternative Preference Scores (Top 10)</h2>
                <p class="text-xs text-slate-400 mt-0.5">Peringkat #1 ditandai aksen oranye untuk membedakan kandidat teratas.</p>
            </div>
            <span class="text-xs font-mono text-slate-400">Skor $V_i$ (0 – 1)</span>
        </div>

        <div class="h-72 relative">
            <canvas id="topsisChart"
                    data-labels='@json(array_map(fn($r) => $r["motor"]->kode . " - " . $r["motor"]->alternatif, $top10Safe))'
                    data-scores='@json(array_map(fn($r) => (float) $r["skor"], $top10Safe))'>
            </canvas>
            <p id="chartFallback" class="hidden text-xs text-amber-300 mt-3">
                Grafik belum tampil (cek koneksi Chart.js atau Console F12). Tabel peringkat di bawah tetap lengkap.
            </p>
        </div>
    </section>

    <!-- Full Ranking Table -->
    <section class="bg-slate-900/80 border border-slate-800/90 rounded-3xl p-6 sm:p-7">
        <div class="flex flex-wrap items-baseline justify-between gap-2 mb-5">
            <h2 class="text-base sm:text-lg font-bold text-white tracking-tight">
                Final Ranking Preview ({{ count($results ?? []) }} Alternatif)
            </h2>
            <a href="{{ route('topsis.calculation') }}" class="text-xs text-emerald-400 hover:underline font-medium">
                Lihat Matriks Step 1–6 →
            </a>
        </div>

        <div class="overflow-x-auto max-h-[540px] rounded-2xl border border-slate-800/70">
            <table class="w-full text-left text-xs border-collapse num-tabular">
                <thead class="sticky top-0 bg-slate-900/95 backdrop-blur border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="py-3.5 px-3.5">Rank</th>
                        <th class="py-3.5 px-3.5">Kode</th>
                        <th class="py-3.5 px-3.5">Alternatif</th>
                        <th class="py-3.5 px-3.5">Kategori</th>
                        <th class="py-3.5 px-3.5">D+</th>
                        <th class="py-3.5 px-3.5">D-</th>
                        <th class="py-3.5 px-3.5">Preference (Vi)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($results ?? [] as $row)
                        <tr class="{{ $row['rank'] === 1 ? 'bg-orange-500/10' : ($row['rank'] <= 3 ? 'bg-emerald-500/5' : 'hover:bg-slate-800/35 transition') }}">
                            <td class="py-3 px-3.5 font-mono font-bold {{ $row['rank'] === 1 ? 'text-orange-400' : ($row['rank'] <= 3 ? 'text-emerald-300' : 'text-slate-300') }}">
                                #{{ $row['rank'] }}
                            </td>
                            <td class="py-3 px-3.5 font-mono text-emerald-400 whitespace-nowrap">{{ $row['motor']->kode }}</td>
                            <td class="py-3 px-3.5 font-medium text-white">{{ $row['motor']->alternatif }}</td>
                            <td class="py-3 px-3.5 text-slate-400 whitespace-nowrap">{{ $row['motor']->klasifikasi_komuter }}</td>
                            <td class="py-3 px-3.5 font-mono text-slate-300">{{ number_format((float) $row['d_plus'], 4) }}</td>
                            <td class="py-3 px-3.5 font-mono text-slate-300">{{ number_format((float) $row['d_minus'], 4) }}</td>
                            <td class="py-3 px-3.5 font-mono font-bold text-emerald-400">{{ number_format((float) $row['skor'], 4) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada hasil perhitungan TOPSIS.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const canvas = document.getElementById('topsisChart');
    const fallback = document.getElementById('chartFallback');
    if (!canvas) return;

    let labels = [];
    let scores = [];
    try {
        labels = JSON.parse(canvas.dataset.labels || '[]');
        scores = JSON.parse(canvas.dataset.scores || '[]');
    } catch (e) {
        fallback?.classList.remove('hidden');
        return;
    }

    if (typeof Chart === 'undefined' || !labels.length) {
        fallback?.classList.remove('hidden');
        return;
    }

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Preference Value (Vi)',
                data: scores,
                backgroundColor: labels.map((_, i) => i === 0 ? '#f97316' : '#10b981'),
                borderRadius: 8,
                maxBarThickness: 44,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#1e293b' }, ticks: { color: '#94a3b8' } },
                x: { grid: { display: false }, ticks: { color: '#cbd5e1', maxRotation: 25, minRotation: 10 } }
            }
        }
    });
})();
</script>
@endsection