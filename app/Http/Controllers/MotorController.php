<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;

class MotorController extends Controller
{
    public function index(Request $request)
    {
        $motor = Motor::filter($request->only(['search', 'merek', 'kategori']))->orderBy('id')->paginate(15)->withQueryString();
        $brands = Motor::select('merek')->distinct()->orderBy('merek')->pluck('merek');
        $kategori = Motor::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        $validation = [
            'total_rows' => Motor::count(),
            'no_missing' => Motor::whereNull('harga_otr')->orWhereNull('konsumsi_bbm')->count() === 0,
            'numeric_valid' => Motor::where('harga_otr', '<=', 0)->count() === 0,
        ];

        return view('spk.dataset.index', compact('motor', 'brands', 'kategori', 'validation'));
    }

    public function create()
    {
        return view('spk.dataset.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateMotor($request);
        Motor::create($validated);

        return redirect()->route('dataset.index')->with('success', 'Data motor berhasil ditambahkan!');
    }

    public function edit(Motor $motor)
    {
        return view('spk.dataset.edit', compact('motor'));
    }

    public function update(Request $request, Motor $motor)
    {
        $validated = $this->validateMotor($request, $motor->id);
        $motor->update($validated);

        return redirect()->route('dataset.index')->with('success', 'Data motor berhasil diperbarui!');
    }

    public function destroy(Motor $motor)
    {
        $motor->delete();

        return redirect()->route('dataset.index')->with('success', 'Data motor berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,txt|max:5120']);

        $file = fopen($request->file('file')->getRealPath(), 'r');
        fgetcsv($file); // Lewati header

        while (($row = fgetcsv($file)) !== false) {
            if (count($row) < 12) continue;

            Motor::updateOrCreate(
                ['kode' => trim($row[0])],
                [
                    'alternatif'          => trim($row[1]),
                    'merek'               => trim($row[2]),
                    'tahun'               => (int) $row[3],
                    'kategori'            => trim($row[4]),
                    'klasifikasi_komuter' => trim($row[5]),
                    'harga_otr'           => (float) $row[6],
                    'konsumsi_bbm'        => (float) $row[7],
                    'kapasitas_mesin'     => (float) $row[8],
                    'tenaga'              => (float) $row[9],
                    'berat'               => (float) $row[10],
                    'kesesuaian_kategori' => (int) $row[11],
                ]
            );
        }
        fclose($file);

        return redirect()->route('dataset.index')->with('success', 'Dataset CSV berhasil diimpor!');
    }

    private function validateMotor(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'kode'                => 'required|string|max:10|unique:motorcycles,kode,' . $ignoreId,
            'alternatif'          => 'required|string|max:255',
            'merek'               => 'required|string|max:50',
            'tahun'               => 'required|integer|min:2020|max:2030',
            'kategori'            => 'required|string|max:50',
            'klasifikasi_komuter' => 'required|string|max:100',
            'harga_otr'           => 'required|numeric|min:1',
            'konsumsi_bbm'        => 'required|numeric|min:1',
            'kapasitas_mesin'     => 'required|numeric|min:50',
            'tenaga'              => 'required|numeric|min:1',
            'berat'               => 'required|numeric|min:30',
            'kesesuaian_kategori' => 'required|integer|min:1|max:5',
        ]);
    }
}
