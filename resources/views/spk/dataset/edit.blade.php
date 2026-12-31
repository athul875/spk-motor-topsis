@extends('layouts.app')

@section('title', 'Edit Motor — SPK Motor Komuter TOPSIS')

@section('content')
<div class="bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6 sm:p-9 max-w-3xl mx-auto">
    <div class="flex items-start justify-between gap-4 mb-7 pb-4 border-b border-slate-800">
        <div>
            <p class="text-[11px] font-mono uppercase tracking-wider text-emerald-400">Dataset • Edit {{ $motor->kode }}</p>
            <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight mt-1">{{ $motor->alternatif }}</h1>
        </div>
        <a href="{{ route('dataset.index') }}" class="text-xs text-slate-400 hover:text-white transition pt-1">← Kembali</a>
    </div>

    <form action="{{ route('dataset.update', $motor) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-4 text-xs">
        @csrf @method('PUT')
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Kode Alternatif</label>
            <input type="text" name="kode" value="{{ old('kode', $motor->kode) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Nama Model Motor</label>
            <input type="text" name="alternatif" value="{{ old('alternatif', $motor->alternatif) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Merek (APM)</label>
            <input type="text" name="merek" value="{{ old('merek', $motor->merek) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Tahun Model</label>
            <input type="number" name="tahun" value="{{ old('tahun', $motor->tahun) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Kategori Pabrikan</label>
            <input type="text" name="kategori" value="{{ old('kategori', $motor->kategori) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Klasifikasi Komuter</label>
            <input type="text" name="klasifikasi_komuter" value="{{ old('klasifikasi_komuter', $motor->klasifikasi_komuter) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C1: Harga OTR (Juta Rp) <span class="text-orange-400 font-mono">[Cost]</span>
            </label>
            <input type="number" step="0.1" name="harga_otr" value="{{ old('harga_otr', $motor->harga_otr) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C2: Konsumsi BBM (km/L) <span class="text-emerald-400 font-mono">[Benefit]</span>
            </label>
            <input type="number" step="0.1" name="konsumsi_bbm" value="{{ old('konsumsi_bbm', $motor->konsumsi_bbm) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C3: Kapasitas Mesin (cc) <span class="text-emerald-400 font-mono">[Benefit]</span>
            </label>
            <input type="number" step="0.1" name="kapasitas_mesin" value="{{ old('kapasitas_mesin', $motor->kapasitas_mesin) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C4: Tenaga Maksimal (HP) <span class="text-emerald-400 font-mono">[Benefit]</span>
            </label>
            <input type="number" step="0.1" name="tenaga" value="{{ old('tenaga', $motor->tenaga) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C5: Berat Kendaraan (kg) <span class="text-orange-400 font-mono">[Cost]</span>
            </label>
            <input type="number" step="0.1" name="berat" value="{{ old('berat', $motor->berat) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C6: Kesesuaian Kategori <span class="text-emerald-400 font-mono">[Benefit]</span>
            </label>
            <select name="kesesuaian_kategori" required
                    class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                @foreach([5 => '5 — Matic / Scooter', 4 => '4 — Bebek / Cub', 3 => '3 — Naked / Touring', 2 => '2 — Sport Fairing', 1 => '1 — Trail / Supermoto'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('kesesuaian_kategori', $motor->kesesuaian_kategori) == $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2 flex justify-end gap-3 mt-5 pt-4 border-t border-slate-800">
            <a href="{{ route('dataset.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold transition">Update Data</button>
        </div>
    </form>
</div>
@endsection