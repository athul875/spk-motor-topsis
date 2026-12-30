@extends('layouts.app')

@section('content')
@php $best = $results[0] ?? null; @endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-white">Results & Final Ranking</h1>
        <a href="{{ route('topsis.export') }}"
           class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-xs">
            Download Hasil (.CSV)
        </a>
    </div>

    @if($best)
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-5">
            <p class="text-xs text-slate-400">Method</p>
            <p class="text-2xl font-bold text-white mt-1">TOPSIS</p>
        </div>
        <div class="bg-slate-900/70 border border-emerald-500/40 rounded-2xl p-5">
            <p class="text-xs text-emerald-400">Best Alternative (Rank #1)</p>
            <p class="text-xl font-bold text-white mt-1">{{ $best['motor']->kode }} — {{ $best['motor']->alternatif }}</p>
            <p class="text-xs text-slate-400 mt-1">Rp {{ $best['motor']->harga_otr }} Jt • {{ $best['motor']->konsumsi_bbm }} km/L • {{ $best['motor']->tenaga }} HP</p>
        </div>
        <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-5">
            <p class="text-xs text-slate-400">Best Score (Vi)</p>
            <p class="text-2xl font-bold text-orange-400 mt-1">{{ $best['skor'] }}</p>
            <p class="text-xs text-slate-400 mt-1">D+ = {{ $best['d_plus'] }} | D- = {{ $best['d_minus'] }}</p>
        </div>
    </div>
    @endif

    <!-- Grafik Bar Chart Top 10 -->
    <div class="bg-slate-900/70 border border-slate-800 rounded-3xl p-6">
        <h2 class="text-base font-semibold text-white mb-4">Alternative Preference Scores (Top 10 Motor Terbaik)</h2>
        <div class="h-72">
            <canvas id="topsisChart"></canvas>
        </div>
    </div>

    <!-- Tabel Peringkat Keseluruhan -->
    <div class="bg-slate-900/70 border border-slate-800 rounded-3xl p-6">
        <h2 class="text-base font-semibold text-white mb-4">Final Ranking Preview ({{ count($results) }} Alternatif)</h2>
        <div class="overflow-x-auto max-h-[500px]">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="sticky top-0 bg-slate-900">
                    <tr class="border-b border-slate-800 text-slate-400">
                        <th class="py-3 px-3">Rank</th>
                        <th class="py-3 px-3">Kode</th>
                        <th class="py-3 px-3">Alternatif</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3">D+</th>
                        <th class="py-3 px-3">D-</th>
                        <th class="py-3 px-3">Preference Value (Vi)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @foreach($results as $row)
                    <tr class="{{ $row['rank'] <= 3 ? 'bg-emerald-500/5' : 'hover:bg-slate-800/30' }}">
                        <td class="py-2.5 px-3 font-bold {{ $row['rank'] === 1 ? 'text-orange-400' : 'text-slate-300' }}">#{{ $row['rank'] }}</td>
                        <td class="py-2.5 px-3 font-mono text-emerald-400">{{ $row['motor']->kode }}</td>
                        <td class="py-2.5 px-3 font-medium text-white">{{ $row['motor']->alternatif }}</td>
                        <td class="py-2.5 px-3 text-slate-400">{{ $row['motor']->klasifikasi_komuter }}</td>
                        <td class="py-2.5 px-3 font-mono">{{ $row['d_plus'] }}</td>
                        <td class="py-2.5 px-3 font-mono">{{ $row['d_minus'] }}</td>
                        <td class="py-2.5 px-3 font-mono font-bold text-emerald-400">{{ $row['skor'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.step-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const step = btn.dataset.step;

        document.querySelectorAll('.step-panel').forEach(el => el.classList.add('hidden'));
        document.getElementById('step-' + step).classList.remove('hidden');

        document.querySelectorAll('.step-btn').forEach(b => {
            b.classList.remove('bg-emerald-500', 'text-slate-950');
            b.classList.add('bg-slate-950', 'text-slate-300');
        });
        btn.classList.remove('bg-slate-950', 'text-slate-300');
        btn.classList.add('bg-emerald-500', 'text-slate-950');
    });
});
</script>
@endsection