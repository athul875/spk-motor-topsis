<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode')->get();
        return view('spk.kriteria.index', compact('kriteria'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'kriteria'         => 'required|array',
            'kriteria.*.tipe'  => 'required|in:cost,benefit',
            'kriteria.*.bobot' => 'required|numeric|min:0|max:100',
        ]);

        foreach ($request->input('kriteria') as $id => $values) {
            Kriteria::where('id', $id)->update([
                'tipe'  => $values['tipe'],
                'bobot' => (float) $values['bobot'],
            ]);
        }

        return redirect()->route('kriteria.index')->with('success', 'Kriteria & bobot berhasil diperbarui!');
    }

    public function reset()
    {
        $defaults = [
            'C1' => ['tipe' => 'cost', 'bobot' => 25.00],
            'C2' => ['tipe' => 'benefit', 'bobot' => 20.00],
            'C3' => ['tipe' => 'benefit', 'bobot' => 10.00],
            'C4' => ['tipe' => 'benefit', 'bobot' => 15.00],
            'C5' => ['tipe' => 'cost', 'bobot' => 10.00],
            'C6' => ['tipe' => 'benefit', 'bobot' => 20.00],
        ];

        foreach ($defaults as $kode => $val) {
            Kriteria::where('kode', $kode)->update($val);
        }

        return redirect()->route('kriteria.index')->with('success', 'Bobot kriteria dikembalikan ke default penelitian.');
    }
}
