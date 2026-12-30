@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Top Section: Import CSV & Data Validation -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-white">Upload Dataset (CSV)</h2>
                <a href="{{ route('dataset.create') }}"
                   class="px-3.5 py-1.5 rounded-xl bg-orange-500 hover:bg-orange-400 text-white font-semibold text-xs">
                    + Tambah Motor Manual
                </a>
            </div>
            <p class="text-xs text-slate-400 mt-1">Unggah file CSV 12 kolom untuk memperbarui atau menambah data motor.</p>
            <form action="{{ route('dataset.import') }}" method="POST" enctype="multipart/form-data" class="mt-4 flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="file" name="file" accept=".csv,.txt" required
                       class="block w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-500 file:text-slate-950 hover:file:bg-emerald-400 bg-slate-950 border border-slate-800 rounded-xl">
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-xs shrink-0">
                    Import CSV
                </button>
            </form>
        </div>

        <!-- Data Validation Card -->
        <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-base font-semibold text-white">Data Validation</h2>
            <div class="mt-2 px-3 py-2 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs">
                Dataset valid dan siap diproses ({{ $validation['total_rows'] }} alternatif terdeteksi).
            </div>
            <div class="grid grid-cols-2 gap-2 mt-3 text-xs text-slate-300">
                <div>✅ Alternative column detected</div>
                <div>✅ {{ $validation['no_missing'] ? 'No missing values' : 'Missing values found' }}</div>
                <div>✅ 6 Criterion columns detected</div>
                <div>✅ {{ $validation['numeric_valid'] ? 'Numeric criterion values' : 'Check numeric values' }}</div>
            </div>
        </div>
    </div>

    <!-- Filter & Tabel Data Motor -->
    <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6">
        <form method="GET" action="{{ route('dataset.index') }}" class="flex flex-wrap gap-3 mb-4 text-xs">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama motor..."
                   class="bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2 text-white w-60">
            <select name="merek" class="bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-white">
                <option value="">Semua Merek</option>
                @foreach($brands as $b)
                    <option value="{{ $b }}" @selected(request('merek') === $b)>{{ $b }}</option>
                @endforeach
            </select>
            <select name="kategori" class="bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-white">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $cat)
                    <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-medium">Filter</button>
            @if(request()->hasAny(['search', 'merek', 'kategori']))
                <a href="{{ route('dataset.index') }}" class="px-4 py-2 rounded-xl text-slate-400 hover:text-white">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400">
                        <th class="py-3 px-2">Kode</th>
                        <th class="py-3 px-2">Alternatif</th>
                        <th class="py-3 px-2">Merek</th>
                        <th class="py-3 px-2">C1 Harga</th>
                        <th class="py-3 px-2">C2 BBM</th>
                        <th class="py-3 px-2">C3 CC</th>
                        <th class="py-3 px-2">C4 HP</th>
                        <th class="py-3 px-2">C5 Berat</th>
                        <th class="py-3 px-2">C6 Skor</th>
                        <th class="py-3 px-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($motor as $m)
                    <tr class="hover:bg-slate-800/30">
                        <td class="py-2.5 px-2 font-mono text-emerald-400">{{ $m->kode }}</td>
                        <td class="py-2.5 px-2 font-medium text-white">{{ $m->alternatif }}</td>
                        <td class="py-2.5 px-2 text-slate-300">{{ $m->merek }}</td>
                        <td class="py-2.5 px-2">{{ $m->harga_otr }} Jt</td>
                        <td class="py-2.5 px-2">{{ $m->konsumsi_bbm }} km/L</td>
                        <td class="py-2.5 px-2">{{ $m->kapasitas_mesin }} cc</td>
                        <td class="py-2.5 px-2">{{ $m->tenaga }} HP</td>
                        <td class="py-2.5 px-2">{{ $m->berat }} kg</td>
                        <td class="py-2.5 px-2 font-semibold text-orange-400">{{ $m->kesesuaian_kategori }}</td>
                        <td class="py-2.5 px-2 text-right space-x-2">
                            <a href="{{ route('dataset.edit', $m) }}" class="text-emerald-400 hover:underline">Edit</a>
                            <form action="{{ route('dataset.destroy', $m) }}" method="POST" class="inline" onsubmit="return confirm('Hapus motor {{ $m->alternatif }}?')">
                                @csrf @method('DELETE')
                                <button class="text-rose-400 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="py-6 text-center text-slate-400">Belum ada data motor.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $motor->links() }}
        </div>
    </div>
</div>
@endsection