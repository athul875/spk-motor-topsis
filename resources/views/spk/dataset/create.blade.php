@extends('layouts.app')

@section('content')
<div class="bg-slate-900/70 border border-slate-800 rounded-3xl p-6 sm:p-8 max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-white">Tambah Alternatif Sepeda Motor</h1>
        <a href="{{ route('dataset.index') }}" class="text-xs text-slate-400 hover:text-white">← Kembali</a>
    </div>

    <form action="{{ route('dataset.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
        @csrf
        <div>
            <label class="block text-slate-400 mb-1">Kode Alternatif</label>
            <input type="text" name="kode" value="{{ old('kode') }}" placeholder="Contoh: A109" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">Nama Model Motor</label>
            <input type="text" name="alternatif" value="{{ old('alternatif') }}" placeholder="Contoh: Honda PCX 160" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">Merek (APM)</label>
            <input type="text" name="merek" value="{{ old('merek') }}" placeholder="Honda / Yamaha / Suzuki" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">Tahun Model</label>
            <input type="number" name="tahun" value="{{ old('tahun', 2025) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">Kategori Pabrikan</label>
            <input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Scooter / Naked bike / Sport" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">Klasifikasi Komuter</label>
            <input type="text" name="klasifikasi_komuter" value="{{ old('klasifikasi_komuter') }}" placeholder="Matic / Scooter (CVT Otomatis)" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C1: Harga OTR (Juta Rp) [Cost]</label>
            <input type="number" step="0.1" name="harga_otr" value="{{ old('harga_otr') }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C2: Konsumsi BBM (km/L) [Benefit]</label>
            <input type="number" step="0.1" name="konsumsi_bbm" value="{{ old('konsumsi_bbm') }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C3: Kapasitas Mesin (cc) [Benefit]</label>
            <input type="number" step="0.1" name="kapasitas_mesin" value="{{ old('kapasitas_mesin') }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C4: Tenaga Maksimal (HP) [Benefit]</label>
            <input type="number" step="0.1" name="tenaga" value="{{ old('tenaga') }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C5: Berat Kendaraan (kg) [Cost]</label>
            <input type="number" step="0.1" name="berat" value="{{ old('berat') }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C6: Kesesuaian Kategori (Skor 1-5) [Benefit]</label>
            <select name="kesesuaian_kategori" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
                <option value="5">5 — Matic / Scooter (CVT Otomatis)</option>
                <option value="4">4 — Bebek / Cub (Semi-Otomatis)</option>
                <option value="3">3 — Naked / Classic / Touring Tegak</option>
                <option value="2">2 — Sport Fairing (Menunduk)</option>
                <option value="1">1 — Trail / Enduro / Supermoto</option>
            </select>
        </div>

        <div class="sm:col-span-2 flex justify-end gap-3 mt-4">
            <a href="{{ route('dataset.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 text-slate-300">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold">Simpan Data</button>
        </div>
    </form>
</div>
@endsection