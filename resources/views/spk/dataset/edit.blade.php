@extends('layouts.app')

@section('content')
<div class="bg-slate-900/70 border border-slate-800 rounded-3xl p-6 sm:p-8 max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-white">Edit Motor: {{ $motorcycle->kode }} — {{ $motorcycle->alternatif }}</h1>
        <a href="{{ route('dataset.index') }}" class="text-xs text-slate-400 hover:text-white">← Kembali</a>
    </div>

    <form action="{{ route('dataset.update', $motorcycle) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
        @csrf @method('PUT')
        <div>
            <label class="block text-slate-400 mb-1">Kode Alternatif</label>
            <input type="text" name="kode" value="{{ old('kode', $motorcycle->kode) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">Nama Model Motor</label>
            <input type="text" name="alternatif" value="{{ old('alternatif', $motorcycle->alternatif) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">Merek (APM)</label>
            <input type="text" name="merek" value="{{ old('merek', $motorcycle->merek) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">Tahun Model</label>
            <input type="number" name="tahun" value="{{ old('tahun', $motorcycle->tahun) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">Kategori Pabrikan</label>
            <input type="text" name="kategori" value="{{ old('kategori', $motorcycle->kategori) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">Klasifikasi Komuter</label>
            <input type="text" name="klasifikasi_komuter" value="{{ old('klasifikasi_komuter', $motorcycle->klasifikasi_komuter) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C1: Harga OTR (Juta Rp)</label>
            <input type="number" step="0.1" name="harga_otr" value="{{ old('harga_otr', $motorcycle->harga_otr) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C2: Konsumsi BBM (km/L)</label>
            <input type="number" step="0.1" name="konsumsi_bbm" value="{{ old('konsumsi_bbm', $motorcycle->konsumsi_bbm) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C3: Kapasitas Mesin (cc)</label>
            <input type="number" step="0.1" name="kapasitas_mesin" value="{{ old('kapasitas_mesin', $motorcycle->kapasitas_mesin) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C4: Tenaga Maksimal (HP)</label>
            <input type="number" step="0.1" name="tenaga" value="{{ old('tenaga', $motorcycle->tenaga) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C5: Berat Kendaraan (kg)</label>
            <input type="number" step="0.1" name="berat" value="{{ old('berat', $motorcycle->berat) }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
        </div>
        <div>
            <label class="block text-slate-400 mb-1">C6: Kesesuaian Kategori (Skor 1-5)</label>
            <select name="kesesuaian_kategori" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white">
                @foreach([5 => '5 — Matic / Scooter', 4 => '4 — Bebek / Cub', 3 => '3 — Naked / Touring', 2 => '2 — Sport Fairing', 1 => '1 — Trail / Supermoto'] as $val => $label)
                    <option value="{{ $val }}" @selected($motorcycle->kesesuaian_kategori == $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2 flex justify-end gap-3 mt-4">
            <a href="{{ route('dataset.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 text-slate-300">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold">Update Data</button>
        </div>
    </form>
</div>
@endsection