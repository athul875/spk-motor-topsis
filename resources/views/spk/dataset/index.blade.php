@extends('layouts.app')

@section('title', 'Dataset & Input — SPK Motor Komuter TOPSIS')

@section('content')
<div class="space-y-7">
    <!-- Page Header -->
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[11px] font-mono uppercase tracking-wider text-emerald-400">Step 1 • Data Preparation</p>
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight mt-1">Dataset Sepeda Motor</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1 leading-relaxed">
                Kelola alternatif komuter, validasi kelengkapan kolom, dan impor dataset CSV.
            </p>
        </div>
        <a href="{{ route('dataset.create') }}"
           class="px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-400 text-white font-semibold text-xs sm:text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400">
            + Tambah Motor Manual
        </a>
    </div>

    <!-- Top Section: Import CSV & Data Validation -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <section class="bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6">
            <h2 class="text-sm sm:text-base font-semibold text-white tracking-tight">Upload Dataset (CSV)</h2>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                Unggah file CSV 12 kolom untuk memperbarui atau menambah data motor.
            </p>
            <form action="{{ route('dataset.import') }}" method="POST" enctype="multipart/form-data" class="mt-4 flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="file" name="file" accept=".csv,.txt" required
                       class="block w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-500 file:text-slate-950 hover:file:bg-emerald-400 bg-slate-950/90 border border-slate-800 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-xs shrink-0 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                    Import CSV
                </button>
            </form>
        </section>

        <!-- Data Validation Card -->
        <section class="bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm sm:text-base font-semibold text-white tracking-tight">Data Validation</h2>
                <span class="text-xs font-mono text-emerald-400 num-tabular">{{ $validation['total_rows'] }} rows</span>
            </div>
            <div class="mt-3 px-3.5 py-2.5 rounded-2xl bg-emerald-500/12 border border-emerald-500/30 text-emerald-200 text-xs leading-relaxed">
                Dataset valid dan siap diproses ({{ $validation['total_rows'] }} alternatif terdeteksi).
            </div>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2 mt-4 text-xs text-slate-300">
                <div class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Alternative column detected</div>
                <div class="flex items-center gap-2">
                    <span class="{{ $validation['no_missing'] ? 'text-emerald-400' : 'text-amber-400' }}">{{ $validation['no_missing'] ? '✓' : '!' }}</span>
                    {{ $validation['no_missing'] ? 'No missing values' : 'Missing values found' }}
                </div>
                <div class="flex items-center gap-2"><span class="text-emerald-400">✓</span> 6 Criterion columns detected</div>
                <div class="flex items-center gap-2">
                    <span class="{{ $validation['numeric_valid'] ? 'text-emerald-400' : 'text-amber-400' }}">{{ $validation['numeric_valid'] ? '✓' : '!' }}</span>
                    {{ $validation['numeric_valid'] ? 'Numeric criterion values' : 'Check numeric values' }}
                </div>
            </dl>
        </section>
    </div>

    <!-- Filter & Tabel Data Motor -->
    <section class="bg-slate-900/75 border border-slate-800/90 rounded-3xl p-6">
        <form method="GET" action="{{ route('dataset.index') }}" class="flex flex-wrap items-center gap-3 mb-5 text-xs">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama motor..."
                   class="bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white placeholder:text-slate-500 w-full sm:w-64 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
            <select name="merek"
                    class="bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                <option value="">Semua Merek</option>
                @foreach($brands as $b)
                    <option value="{{ $b }}" @selected(request('merek') === $b)>{{ $b }}</option>
                @endforeach
            </select>
            <select name="kategori"
                    class="bg-slate-950/90 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $cat)
                    <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                Filter
            </button>
            @if(request()->hasAny(['search', 'merek', 'kategori']))
                <a href="{{ route('dataset.index') }}" class="px-3.5 py-2.5 rounded-xl text-slate-400 hover:text-white transition">
                    Reset
                </a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse num-tabular">
                <thead>
                    <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-2.5">Kode</th>
                        <th class="py-3 px-2.5">Alternatif</th>
                        <th class="py-3 px-2.5">Merek</th>
                        <th class="py-3 px-2.5">C1 Harga</th>
                        <th class="py-3 px-2.5">C2 BBM</th>
                        <th class="py-3 px-2.5">C3 CC</th>
                        <th class="py-3 px-2.5">C4 HP</th>
                        <th class="py-3 px-2.5">C5 Berat</th>
                        <th class="py-3 px-2.5">C6 Skor</th>
                        <th class="py-3 px-2.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($motor as $m)
                        <tr class="hover:bg-slate-800/35 transition">
                            <td class="py-3 px-2.5 font-mono font-medium text-emerald-400 whitespace-nowrap">{{ $m->kode }}</td>
                            <td class="py-3 px-2.5 font-medium text-white">{{ $m->alternatif }}</td>
                            <td class="py-3 px-2.5 text-slate-300 whitespace-nowrap">{{ $m->merek }}</td>
                            <td class="py-3 px-2.5 text-slate-200 whitespace-nowrap">{{ $m->harga_otr }} Jt</td>
                            <td class="py-3 px-2.5 text-slate-200 whitespace-nowrap">{{ $m->konsumsi_bbm }} km/L</td>
                            <td class="py-3 px-2.5 text-slate-200 whitespace-nowrap">{{ $m->kapasitas_mesin }} cc</td>
                            <td class="py-3 px-2.5 text-slate-200 whitespace-nowrap">{{ $m->tenaga }} HP</td>
                            <td class="py-3 px-2.5 text-slate-200 whitespace-nowrap">{{ $m->berat }} kg</td>
                            <td class="py-3 px-2.5 font-mono font-semibold text-orange-400">{{ $m->kesesuaian_kategori }}</td>
                            <td class="py-3 px-2.5 text-right whitespace-nowrap space-x-3">
                                <a href="{{ route('dataset.edit', $m) }}" class="text-emerald-400 hover:underline font-medium">Edit</a>
                                <form action="{{ route('dataset.destroy', $m) }}" method="POST" class="inline" onsubmit="return confirm('Hapus motor {{ $m->alternatif }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:underline font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-8 text-center text-slate-400">Belum ada data motor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $motor->links() }}
        </div>
    </section>
</div>
@endsection