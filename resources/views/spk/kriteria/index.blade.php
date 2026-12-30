@extends('layouts.app')

@section('content')
<div class="bg-slate-900/70 border border-slate-800 rounded-3xl p-6 sm:p-8 max-w-4xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-white">Criteria Settings</h1>
            <p class="text-xs text-slate-400 mt-1">
                Pilih <strong class="text-emerald-400">Benefit</strong> jika nilai lebih tinggi lebih disukai, dan <strong class="text-orange-400">Cost</strong> jika nilai lebih rendah lebih disukai.
            </p>
        </div>
        <form action="{{ route('kriteria.reset') }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs text-slate-200">
                Reset Default Penelitian
            </button>
        </form>
    </div>

    <form action="{{ route('kriteria.update') }}" method="POST">
        @csrf
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400 text-xs">
                        <th class="py-3 px-3">Kode</th>
                        <th class="py-3 px-3">Kriteria</th>
                        <th class="py-3 px-3">Satuan</th>
                        <th class="py-3 px-3">Attribute Type</th>
                        <th class="py-3 px-3">Weight (%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @foreach($kriteria as $c)
                    <tr>
                        <td class="py-3 px-3 font-mono text-emerald-400 font-semibold">{{ $c->kode }}</td>
                        <td class="py-3 px-3 text-white font-medium">{{ $c->nama }}</td>
                        <td class="py-3 px-3 text-xs text-slate-400">{{ $c->satuan }}</td>
                        <td class="py-3 px-3">
                            <select name="criteria[{{ $c->id }}][tipe]" class="bg-slate-950 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white">
                                <option value="benefit" @selected($c->tipe === 'benefit')>Benefit</option>
                                <option value="cost" @selected($c->tipe === 'cost')>Cost</option>
                            </select>
                        </td>
                        <td class="py-3 px-3">
                            <input type="number" step="0.01" name="kriteria[{{ $c->id }}][bobot]" value="{{ $c->bobot }}"
                                   class="w-24 bg-slate-950 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between">
            <span class="text-xs text-slate-400">Total Bobot: <strong class="text-white">{{ $kriteria->sum('bobot') }}%</strong></span>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-xs">
                Simpan Konfigurasi
            </button>
        </div>
    </form>
</div>
@endsection