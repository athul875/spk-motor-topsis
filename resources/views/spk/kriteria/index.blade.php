@extends('layouts.app')

@section('title', 'Kriteria & Bobot — SPK Motor Komuter TOPSIS')

@section('content')
@php
    $totalBobot = (float) $kriteria->sum('bobot');
    $isBalanced = abs($totalBobot - 100.0) < 0.01;
@endphp

<div class="bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6 sm:p-9 max-w-4xl mx-auto">
    <div class="flex flex-wrap items-start justify-between gap-4 pb-5 mb-7 border-b border-slate-800">
        <div>
            <p class="text-[11px] font-mono uppercase tracking-wider text-emerald-400">Step 2 • Weighting</p>
            <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight mt-1">Criteria Settings</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1.5 leading-relaxed max-w-2xl">
                Pilih <strong class="font-semibold text-emerald-400">Benefit</strong> jika nilai lebih tinggi lebih disukai, dan <strong class="font-semibold text-orange-400">Cost</strong> jika nilai lebih rendah lebih disukai.
            </p>
        </div>

        <form action="{{ route('kriteria.reset') }}" method="POST" class="shrink-0">
            @csrf
            <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-medium text-slate-200 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                Reset Default Penelitian
            </button>
        </form>
    </div>

    <form action="{{ route('kriteria.update') }}" method="POST">
        @csrf
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse num-tabular">
                <thead>
                    <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-3.5">Kode</th>
                        <th class="py-3 px-3.5">Kriteria</th>
                        <th class="py-3 px-3.5">Satuan</th>
                        <th class="py-3 px-3.5">Attribute Type</th>
                        <th class="py-3 px-3.5">Weight (%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @foreach($kriteria as $c)
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="py-3.5 px-3.5 font-mono text-xs font-semibold text-emerald-400 whitespace-nowrap">
                                {{ $c->kode }}
                            </td>
                            <td class="py-3.5 px-3.5 text-white font-medium">
                                {{ $c->nama }}
                            </td>
                            <td class="py-3.5 px-3.5 text-xs text-slate-400 whitespace-nowrap">
                                {{ $c->satuan }}
                            </td>
                            <td class="py-3.5 px-3.5">
                                <select name="kriteria[{{ $c->id }}][tipe]"
                                        class="bg-slate-950/90 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                                    <option value="benefit" @selected(old("kriteria.{$c->id}.tipe", $c->tipe) === 'benefit')>Benefit</option>
                                    <option value="cost" @selected(old("kriteria.{$c->id}.tipe", $c->tipe) === 'cost')>Cost</option>
                                </select>
                            </td>
                            <td class="py-3.5 px-3.5">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       max="100"
                                       name="kriteria[{{ $c->id }}][bobot]"
                                       value="{{ old("kriteria.{$c->id}.bobot", $c->bobot) }}"
                                       class="w-28 bg-slate-950/90 border border-slate-800 rounded-xl px-3 py-2 text-xs font-mono text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-7 pt-5 border-t border-slate-800 flex flex-wrap items-center justify-between gap-4">
            <div class="text-xs text-slate-400">
                Total Bobot:
                <strong class="font-mono text-sm ml-1 {{ $isBalanced ? 'text-emerald-400' : 'text-amber-400' }}">
                    {{ rtrim(rtrim(number_format($totalBobot, 2), '0'), '.') }}%
                </strong>
                @unless($isBalanced)
                    <span class="text-[11px] text-amber-300/90 ml-2">(akan dinormalisasi otomatis oleh TOPSIS)</span>
                @endunless
            </div>

            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-xs sm:text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                Simpan Konfigurasi
            </button>
        </div>
    </form>
</div>
@endsection