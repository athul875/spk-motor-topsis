@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-slate-900/70 border border-slate-800 rounded-3xl p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-white">Learning Center — TOPSIS Calculation</h1>
                <p class="text-xs text-slate-400 mt-1">Tinjau setiap tahap perhitungan TOPSIS dari matriks awal hingga nilai preferensi.</p>
            </div>
            <span class="px-4 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-xs font-semibold">
                Selected method: TOPSIS
            </span>
        </div>

        <!-- Tabs 6 Step -->
        <div class="flex flex-wrap gap-2 mt-6 border-b border-slate-800 pb-4 text-xs">
            @foreach([
                1 => '1. Decision Matrix',
                2 => '2. Normalized Matrix',
                3 => '3. Weighted Matrix',
                4 => '4. Ideal Solutions',
                5 => '5. Distances',
                6 => '6. Preference Value'
            ] as $step => $label)
                <button type="button" data-step="{{ $step }}" id="btn-step-{{ $step }}"
                        class="step-btn px-3.5 py-2 rounded-xl font-medium transition {{ $step === 1 ? 'bg-emerald-500 text-slate-950' : 'bg-slate-950 text-slate-300 hover:bg-slate-800' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        @php $sample = array_slice($results, 0, 25); @endphp

        <!-- Step 1 -->
        <div id="step-1" class="step-panel mt-6 overflow-x-auto">
            <h3 class="text-sm font-semibold text-white mb-3">Step 1 — Decision Matrix (Top 25 Preview)</h3>
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400">
                        <th class="py-2 px-2">Kode</th>
                        <th class="py-2 px-2">Alternatif</th>
                        @foreach($criteria as $c)<th class="py-2 px-2">{{ $c->kode }} ({{ $c->nama }})</th>@endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @foreach($sample as $row)
                    <tr>
                        <td class="py-2 px-2 font-mono text-emerald-400">{{ $row['motor']->kode }}</td>
                        <td class="py-2 px-2 text-white">{{ $row['motor']->alternatif }}</td>
                        @foreach($criteria as $c)<td class="py-2 px-2">{{ $row['raw'][$c->kode] }}</td>@endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Step 2 -->
        <div id="step-2" class="step-panel hidden mt-6 overflow-x-auto">
            <h3 class="text-sm font-semibold text-white mb-1">Step 2 — Normalized Matrix (R)</h3>
            <p class="text-xs text-slate-400 mb-3">Pembagi Vektor: @foreach($divisors as $k => $v)<span class="mr-3 font-mono text-emerald-400">{{ $k }}={{ $v }}</span>@endforeach</p>
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400">
                        <th class="py-2 px-2">Kode</th>
                        <th class="py-2 px-2">Alternatif</th>
                        @foreach($criteria as $c)<th class="py-2 px-2">{{ $c->kode }}</th>@endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 font-mono">
                    @foreach($sample as $row)
                    <tr>
                        <td class="py-2 px-2 text-emerald-400">{{ $row['motor']->kode }}</td>
                        <td class="py-2 px-2 font-sans text-white">{{ $row['motor']->alternatif }}</td>
                        @foreach($criteria as $c)<td class="py-2 px-2">{{ $row['norm'][$c->kode] }}</td>@endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Step 3 -->
        <div id="step-3" class="step-panel hidden mt-6 overflow-x-auto">
            <h3 class="text-sm font-semibold text-white mb-3">Step 3 — Weighted Normalized Matrix (Y)</h3>
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400">
                        <th class="py-2 px-2">Kode</th>
                        <th class="py-2 px-2">Alternatif</th>
                        @foreach($criteria as $c)<th class="py-2 px-2">{{ $c->kode }} ({{ $c->bobot }}%)</th>@endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 font-mono">
                    @foreach($sample as $row)
                    <tr>
                        <td class="py-2 px-2 text-emerald-400">{{ $row['motor']->kode }}</td>
                        <td class="py-2 px-2 font-sans text-white">{{ $row['motor']->alternatif }}</td>
                        @foreach($criteria as $c)<td class="py-2 px-2">{{ $row['weighted'][$c->kode] }}</td>@endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Step 4 -->
        <div id="step-4" class="step-panel hidden mt-6 overflow-x-auto">
            <h3 class="text-sm font-semibold text-white mb-3">Step 4 — Ideal Positive (A+) & Ideal Negative (A-)</h3>
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400">
                        <th class="py-3 px-3">Solusi Ideal</th>
                        @foreach($criteria as $c)<th class="py-3 px-3">{{ $c->kode }} ({{ strtoupper($c->tipe) }})</th>@endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 font-mono">
                    <tr class="bg-emerald-500/10">
                        <td class="py-3 px-3 font-bold text-emerald-400">A+ (Ideal Positif)</td>
                        @foreach($criteria as $c)<td class="py-3 px-3 text-white">{{ $ideal['plus'][$c->kode] }}</td>@endforeach
                    </tr>
                    <tr class="bg-rose-500/10">
                        <td class="py-3 px-3 font-bold text-rose-400">A- (Ideal Negatif)</td>
                        @foreach($criteria as $c)<td class="py-3 px-3 text-white">{{ $ideal['minus'][$c->kode] }}</td>@endforeach
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Step 5 -->
        <div id="step-5" class="step-panel hidden mt-6 overflow-x-auto">
            <h3 class="text-sm font-semibold text-white mb-3">Step 5 — Distance to Ideal Solutions (D+ dan D-)</h3>
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400">
                        <th class="py-2 px-2">Kode</th>
                        <th class="py-2 px-2">Alternatif</th>
                        <th class="py-2 px-2">D+</th>
                        <th class="py-2 px-2">D-</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 font-mono">
                    @foreach($sample as $row)
                    <tr>
                        <td class="py-2 px-2 text-emerald-400">{{ $row['motor']->kode }}</td>
                        <td class="py-2 px-2 font-sans text-white">{{ $row['motor']->alternatif }}</td>
                        <td class="py-2 px-2 text-rose-300">{{ $row['d_plus'] }}</td>
                        <td class="py-2 px-2 text-emerald-300">{{ $row['d_minus'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Step 6 -->
        <div id="step-6" class="step-panel hidden mt-6 overflow-x-auto">
            <h3 class="text-sm font-semibold text-white mb-3">Step 6 — Preference Value (Vi)</h3>
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400">
                        <th class="py-2 px-2">Rank</th>
                        <th class="py-2 px-2">Kode</th>
                        <th class="py-2 px-2">Alternatif</th>
                        <th class="py-2 px-2">D+</th>
                        <th class="py-2 px-2">D-</th>
                        <th class="py-2 px-2">Preference Value (Vi)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 font-mono">
                    @foreach($sample as $row)
                    <tr>
                        <td class="py-2 px-2 font-bold text-orange-400">#{{ $row['rank'] }}</td>
                        <td class="py-2 px-2 text-emerald-400">{{ $row['motor']->kode }}</td>
                        <td class="py-2 px-2 font-sans text-white">{{ $row['motor']->alternatif }}</td>
                        <td class="py-2 px-2">{{ $row['d_plus'] }}</td>
                        <td class="py-2 px-2">{{ $row['d_minus'] }}</td>
                        <td class="py-2 px-2 font-bold text-emerald-400">{{ $row['skor'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function showStep(step) {
    document.querySelectorAll('.step-panel').forEach(el => el.classList.add('hidden'));
    document.getElementById('step-' + step).classList.remove('hidden');

    document.querySelectorAll('.step-btn').forEach(btn => {
        btn.classList.remove('bg-emerald-500', 'text-slate-950');
        btn.classList.add('bg-slate-950', 'text-slate-300');
    });
    const activeBtn = document.getElementById('btn-step-' + step);
    activeBtn.classList.remove('bg-slate-950', 'text-slate-300');
    activeBtn.classList.add('bg-emerald-500', 'text-slate-950');
}
</script>
@endsection