@extends('layouts.app')

@section('title', 'Tambah Motor — SPK Motor Komuter TOPSIS')

@section('content')
<div class="bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6 sm:p-9 max-w-3xl mx-auto">
    <div class="flex items-start justify-between gap-4 mb-7 pb-4 border-b border-slate-800">
        <div>
            <p class="text-[11px] font-mono uppercase tracking-wider text-emerald-400">Dataset • Create</p>
            <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight mt-1">Tambah Alternatif Sepeda Motor</h1>
        </div>
        <a href="{{ route('dataset.index') }}" class="text-xs text-slate-400 hover:text-white transition pt-1">← Kembali</a>
    </div>

    <form action="{{ route('dataset.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-4 text-xs">
        @csrf
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Kode Alternatif</label>
            <input type="text" name="kode" value="{{ old('kode') }}" placeholder="Contoh: A109" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Nama Model Motor</label>
            <input type="text" name="alternatif" value="{{ old('alternatif') }}" placeholder="Contoh: Honda PCX 160" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Merek (APM)</label>
            <input type="text" name="merek" value="{{ old('merek') }}" placeholder="Honda / Yamaha / Suzuki" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Tahun Model</label>
            <input type="number" name="tahun" value="{{ old('tahun', 2025) }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Kategori Pabrikan</label>
            <input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Scooter / Naked bike / Sport" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">Klasifikasi Komuter</label>
            <input type="text" name="klasifikasi_komuter" value="{{ old('klasifikasi_komuter') }}" placeholder="Matic / Scooter (CVT Otomatis)" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C1: Harga OTR (Juta Rp) <span class="text-orange-400 font-mono">[Cost]</span>
            </label>
            <input type="number" step="0.1" name="harga_otr" value="{{ old('harga_otr') }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C2: Konsumsi BBM (km/L) <span class="text-emerald-400 font-mono">[Benefit]</span>
            </label>
            <input type="number" step="0.1" name="konsumsi_bbm" value="{{ old('konsumsi_bbm') }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C3: Kapasitas Mesin (cc) <span class="text-emerald-400 font-mono">[Benefit]</span>
            </label>
            <input type="number" step="0.1" name="kapasitas_mesin" value="{{ old('kapasitas_mesin') }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C4: Tenaga Maksimal (HP) <span class="text-emerald-400 font-mono">[Benefit]</span>
            </label>
            <input type="number" step="0.1" name="tenaga" value="{{ old('tenaga') }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C5: Berat Kendaraan (kg) <span class="text-orange-400 font-mono">[Cost]</span>
            </label>
            <input type="number" step="0.1" name="berat" value="{{ old('berat') }}" required
                   class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white num-tabular focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
        </div>
        <div>
            <label class="block text-[11px] font-medium uppercase tracking-wider text-slate-400 mb-1.5">
                C6: Kesesuaian Kategori <span class="text-emerald-400 font-mono">[Benefit]</span>
            </label>
            <select name="kesesuaian_kategori" required
                    class="w-full bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                <option value="5">5 — Matic / Scooter (CVT Otomatis)</option>
                <option value="4">4 — Bebek / Cub (Semi-Otomatis)</option>
                <option value="3">3 — Naked / Classic / Touring Tegak</option>
                <option value="2">2 — Sport Fairing (Menunduk)</option>
                <option value="1">1 — Trail / Enduro / Supermoto</option>
            </select>
        </div>

        <div class="sm:col-span-2 flex justify-end gap-3 mt-5 pt-4 border-t border-slate-800">
            <a href="{{ route('dataset.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold transition">Simpan Data</button>
        </div>
    </form>
</div>
@endsection