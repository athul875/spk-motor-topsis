@extends('layouts.app')

@section('title', 'Proses TOPSIS — SPK Motor Komuter TOPSIS')

@section('content')
@php
    $sample = array_slice($results ?? [], 0, 25);
    $totalResults = count($results ?? []);
    $steps = [
        1 => '1. Decision Matrix (X)',
        2 => '2. Normalized (R)',
        3 => '3. Weighted (Y)',
        4 => '4. Ideal (A+ / A-)',
        5 => '5. Distances (D+ / D-)',
        6 => '6. Preference (Vi)',
    ];
@endphp

<div class="space-y-8">
    <!-- Header & Status -->
    <section class="bg-slate-900/80 border border-slate-800/90 rounded-3xl p-6 sm:p-8 backdrop-blur-md">
        <div class="flex flex-wrap items-start justify-between gap-4 pb-6 border-b border-slate-800">
            <div>
                <div class="flex items-center gap-2 text-[11px] font-mono uppercase tracking-wider text-emerald-400 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Learning Center • Step-by-Step Review</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight mt-1.5">
                    TOPSIS Calculation Matrix
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1.5 leading-relaxed max-w-2xl">
                    Telusuri seluruh tahapan perhitungan TOPSIS dari matriks keputusan hingga nilai preferensi (Vi).
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-3.5 py-1.5 rounded-full bg-emerald-500/12 border border-emerald-500/30 text-emerald-300 text-xs font-semibold">
                    Method: TOPSIS
                </span>
                <a href="{{ route('topsis.results') }}"
                   class="px-4 py-1.5 rounded-full bg-orange-500 hover:bg-orange-400 text-white text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">
                    Lihat Ranking Akhir
                </a>
            </div>
        </div>

        <!-- Ringkasan Bobot & Tipe Kriteria -->
        @if(!empty($criteria) && count($criteria) > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mt-6">
                @foreach($criteria as $c)
                    <div class="bg-slate-950/80 border border-slate-800/90 rounded-2xl p-3.5">
                        <div class="flex items-center justify-between gap-1 text-[11px]">
                            <span class="font-mono font-bold text-emerald-400">{{ $c->kode }}</span>
                            <span class="px-1.5 py-0.5 rounded font-medium {{ $c->tipe === 'cost' ? 'bg-orange-500/15 text-orange-300' : 'bg-emerald-500/15 text-emerald-300' }}">
                                {{ strtoupper($c->tipe) }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-100 font-medium truncate mt-1.5" title="{{ $c->nama }}">{{ $c->nama }}</p>
                        <p class="text-[11px] text-slate-400 font-mono num-tabular mt-1">
                            Bobot: {{ rtrim(rtrim(number_format((float) $c->bobot, 2), '0'), '.') }}%
                        </p>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Step Tabs -->
        <div class="flex flex-wrap gap-2 mt-6 pt-5 border-t border-slate-800 text-xs" role="tablist" aria-label="Tahapan TOPSIS">
            @foreach($steps as $step => $label)
                <button type="button"
                        role="tab"
                        id="btn-step-{{ $step }}"
                        data-step="{{ $step }}"
                        aria-selected="{{ $step === 1 ? 'true' : 'false' }}"
                        class="step-btn px-3.5 py-2 rounded-xl font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 {{ $step === 1 ? 'bg-emerald-500 text-slate-950 font-semibold' : 'bg-slate-950/90 text-slate-300 hover:bg-slate-800 border border-slate-800' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </section>

    @if($totalResults === 0)
        <section class="bg-slate-900/75 border border-amber-500/35 rounded-3xl p-8 sm:p-10 text-center">
            <p class="text-amber-300 font-semibold text-sm sm:text-base">Belum ada data alternatif atau kriteria untuk dihitung.</p>
            <p class="text-xs sm:text-sm text-slate-400 mt-1.5">Silakan import CSV atau tambah data motor terlebih dahulu.</p>
            <a href="{{ route('dataset.index') }}"
               class="inline-block mt-5 px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-semibold transition">
                Ke Halaman Dataset
            </a>
        </section>
    @else
        <!-- Step 1: Decision Matrix -->
        <section id="step-1" class="step-panel bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6 sm:p-7">
            <div class="mb-5">
                <h2 class="text-base font-bold text-white tracking-tight">Step 1 — Decision Matrix (X)</h2>
                <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                    Nilai spesifikasi asli tiap alternatif sebelum normalisasi (preview {{ count($sample) }} dari {{ $totalResults }} data).
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse num-tabular">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-3">Kode</th>
                            <th class="py-3 px-3">Alternatif</th>
                            @foreach($criteria as $c)
                                <th class="py-3 px-3 whitespace-nowrap">{{ $c->kode }} <span class="text-slate-500">({{ $c->satuan }})</span></th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($sample as $row)
                            <tr class="hover:bg-slate-800/35 transition">
                                <td class="py-2.5 px-3 font-mono text-emerald-400 whitespace-nowrap">{{ $row['motor']->kode }}</td>
                                <td class="py-2.5 px-3 text-white font-medium">{{ $row['motor']->alternatif }}</td>
                                @foreach($criteria as $c)
                                    <td class="py-2.5 px-3 font-mono text-slate-200 whitespace-nowrap">{{ $row['raw'][$c->kode] ?? '-' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Step 2: Normalized Matrix -->
        <section id="step-2" class="step-panel hidden bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6 sm:p-7">
            <div class="mb-5">
                <h2 class="text-base font-bold text-white tracking-tight">Step 2 — Normalized Decision Matrix (R)</h2>
                <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                    Rumus: r = x / akar(jumlah x kuadrat). Pembagi:
                    @foreach($divisors as $kode => $div)
                        <span class="font-mono text-emerald-300 ml-2">{{ $kode }}={{ $div }}</span>
                    @endforeach
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse num-tabular">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-3">Kode</th>
                            <th class="py-3 px-3">Alternatif</th>
                            @foreach($criteria as $c)
                                <th class="py-3 px-3">{{ $c->kode }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 font-mono">
                        @foreach($sample as $row)
                            <tr class="hover:bg-slate-800/35 transition">
                                <td class="py-2.5 px-3 text-emerald-400 whitespace-nowrap">{{ $row['motor']->kode }}</td>
                                <td class="py-2.5 px-3 font-sans text-white">{{ $row['motor']->alternatif }}</td>
                                @foreach($criteria as $c)
                                    <td class="py-2.5 px-3 text-slate-200">{{ number_format((float) ($row['norm'][$c->kode] ?? 0), 4) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Step 3: Weighted Matrix -->
        <section id="step-3" class="step-panel hidden bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6 sm:p-7">
            <div class="mb-5">
                <h2 class="text-base font-bold text-white tracking-tight">Step 3 — Weighted Normalized Matrix (Y)</h2>
                <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                    Rumus: y = bobot x r (bobot dinormalisasi agar total = 1).
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse num-tabular">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-3">Kode</th>
                            <th class="py-3 px-3">Alternatif</th>
                            @foreach($criteria as $c)
                                <th class="py-3 px-3 whitespace-nowrap">{{ $c->kode }} <span class="text-slate-500">({{ $c->bobot }}%)</span></th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 font-mono">
                        @foreach($sample as $row)
                            <tr class="hover:bg-slate-800/35 transition">
                                <td class="py-2.5 px-3 text-emerald-400 whitespace-nowrap">{{ $row['motor']->kode }}</td>
                                <td class="py-2.5 px-3 font-sans text-white">{{ $row['motor']->alternatif }}</td>
                                @foreach($criteria as $c)
                                    <td class="py-2.5 px-3 text-slate-200">{{ number_format((float) ($row['weighted'][$c->kode] ?? 0), 4) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Step 4: Ideal Solutions -->
        <section id="step-4" class="step-panel hidden bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6 sm:p-7">
            <div class="mb-5">
                <h2 class="text-base font-bold text-white tracking-tight">Step 4 — Ideal Positive (A+) &amp; Ideal Negative (A-)</h2>
                <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                    Benefit: A+ = nilai maks, A- = nilai min. Cost: A+ = nilai min, A- = nilai maks.
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse num-tabular font-mono">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-3.5">Solusi Ideal</th>
                            @foreach($criteria as $c)
                                <th class="py-3 px-3.5 whitespace-nowrap">{{ $c->kode }} ({{ strtoupper($c->tipe) }})</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        <tr class="bg-emerald-500/10">
                            <td class="py-3.5 px-3.5 font-sans font-bold text-emerald-400">A+ (Ideal Positif)</td>
                            @foreach($criteria as $c)
                                <td class="py-3.5 px-3.5 text-white">{{ number_format((float) ($ideal['plus'][$c->kode] ?? 0), 4) }}</td>
                            @endforeach
                        </tr>
                        <tr class="bg-rose-500/10">
                            <td class="py-3.5 px-3.5 font-sans font-bold text-rose-400">A- (Ideal Negatif)</td>
                            @foreach($criteria as $c)
                                <td class="py-3.5 px-3.5 text-white">{{ number_format((float) ($ideal['minus'][$c->kode] ?? 0), 4) }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Step 5: Distances -->
        <section id="step-5" class="step-panel hidden bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6 sm:p-7">
            <div class="mb-5">
                <h2 class="text-base font-bold text-white tracking-tight">Step 5 — Euclidean Distances (D+ dan D-)</h2>
                <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                    Jarak ke solusi ideal positif (makin kecil makin baik) dan negatif (makin besar makin baik).
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse num-tabular font-mono">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-3">Kode</th>
                            <th class="py-3 px-3 font-sans">Alternatif</th>
                            <th class="py-3 px-3">D+</th>
                            <th class="py-3 px-3">D-</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($sample as $row)
                            <tr class="hover:bg-slate-800/35 transition">
                                <td class="py-2.5 px-3 text-emerald-400 whitespace-nowrap">{{ $row['motor']->kode }}</td>
                                <td class="py-2.5 px-3 font-sans text-white">{{ $row['motor']->alternatif }}</td>
                                <td class="py-2.5 px-3 text-rose-300">{{ number_format((float) $row['d_plus'], 4) }}</td>
                                <td class="py-2.5 px-3 text-emerald-300">{{ number_format((float) $row['d_minus'], 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Step 6: Preference Value -->
        <section id="step-6" class="step-panel hidden bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6 sm:p-7">
            <div class="mb-5">
                <h2 class="text-base font-bold text-white tracking-tight">Step 6 — Preference Value (Vi)</h2>
                <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                    Rumus: Vi = D- / (D- + D+), diurutkan dari skor tertinggi.
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse num-tabular font-mono">
                    <thead>
                        <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-3">Rank</th>
                            <th class="py-3 px-3">Kode</th>
                            <th class="py-3 px-3 font-sans">Alternatif</th>
                            <th class="py-3 px-3">D+</th>
                            <th class="py-3 px-3">D-</th>
                            <th class="py-3 px-3">Preference (Vi)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($sample as $row)
                            <tr class="{{ $row['rank'] === 1 ? 'bg-orange-500/10' : 'hover:bg-slate-800/35 transition' }}">
                                <td class="py-2.5 px-3 font-bold {{ $row['rank'] === 1 ? 'text-orange-400' : 'text-slate-300' }}">#{{ $row['rank'] }}</td>
                                <td class="py-2.5 px-3 text-emerald-400 whitespace-nowrap">{{ $row['motor']->kode }}</td>
                                <td class="py-2.5 px-3 font-sans text-white font-medium">{{ $row['motor']->alternatif }}</td>
                                <td class="py-2.5 px-3 text-slate-300">{{ number_format((float) $row['d_plus'], 4) }}</td>
                                <td class="py-2.5 px-3 text-slate-300">{{ number_format((float) $row['d_minus'], 4) }}</td>
                                <td class="py-2.5 px-3 font-bold text-emerald-400">{{ number_format((float) $row['skor'], 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>

<script>
(() => {
    const buttons = document.querySelectorAll('.step-btn');
    const panels = document.querySelectorAll('.step-panel');

    const activateStep = (step) => {
        panels.forEach((panel) => {
            panel.classList.toggle('hidden', panel.id !== `step-${step}`);
        });

        buttons.forEach((btn) => {
            const isActive = btn.dataset.step === String(step);
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
            btn.className = isActive
                ? 'step-btn px-3.5 py-2 rounded-xl font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 bg-emerald-500 text-slate-950 font-semibold'
                : 'step-btn px-3.5 py-2 rounded-xl font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 bg-slate-950/90 text-slate-300 hover:bg-slate-800 border border-slate-800';
        });
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => activateStep(btn.dataset.step));
    });
})();
</script>
@endsection