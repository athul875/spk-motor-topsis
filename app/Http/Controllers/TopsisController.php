<?php

namespace App\Http\Controllers;

use App\Services\TopsisService;
use Illuminate\Http\Request;

class TopsisController extends Controller
{
    public function __construct(private TopsisService $topsis) {}

    // Halaman Step-by-Step TOPSIS (Step 1 s/d Step 6)
    public function calculation()
    {
        $data = $this->topsis->calculate();
        return view('spk.topsis.calculation', $data);
    }

    // Halaman Final Ranking, Grafik & Detail Pemenang
    public function results()
    {
        $data = $this->topsis->calculate();

        return view('spk.topsis.results', [
            'results'  => $data['results'],
            'top10'    => array_slice($data['results'], 0, 10),
            'criteria' => $data['criteria'],
        ]);
    }

    // Download Hasil ke CSV
    public function exportCsv()
    {
        $data = $this->topsis->calculate();
        $filename = 'Hasil_Perangkingan_TOPSIS_Motor_Komuter.csv';

        return response()->streamDownload(function () use ($data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Rank', 'Kode', 'Alternatif', 'Merek', 'Kategori', 'Harga OTR (Juta)', 'BBM (km/L)', 'D+', 'D-', 'Preference Value (Vi)']);

            foreach ($data['results'] as $row) {
                $m = $row['motor'];
                fputcsv($file, [
                    $row['rank'], $m->kode, $m->alternatif, $m->merek,
                    $m->kategori, $m->harga_otr, $m->konsumsi_bbm,
                    $row['d_plus'], $row['d_minus'], $row['skor'],
                ]);
            }
            fclose($file);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
