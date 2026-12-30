<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Motor;

class TopsisService
{
    /**
     * Menjalankan 6 tahapan perhitungan TOPSIS secara lengkap:
     * 1. Matriks Keputusan (X)
     * 2. Matriks Ternormalisasi Vektor (R)
     * 3. Matriks Ternormalisasi Terbobot (Y)
     * 4. Solusi Ideal Positif (A+) & Negatif (A-)
     * 5. Jarak Solusi Ideal (D+ & D-)
     * 6. Nilai Preferensi (Vi) & Perangkingan
     */
    public function calculate(): array
    {
        $motors = Motor::orderBy('id')->get();
        $kriterias = Kriteria::orderBy('kode')->get();

        // Guard clause jika tabel masih kosong
        if ($motors->isEmpty() || $kriterias->isEmpty()) {
            return [
                'results'  => [],
                'criteria' => $kriterias,
                'divisors' => [],
                'weights'  => [],
                'ideal'    => [
                    'plus'  => [],
                    'minus' => [],
                ],
            ];
        }

        // Normalisasi bobot kriteria (memastikan jumlah total bobot = 1.00)
        $totalWeight = (float) $kriterias->sum('bobot');
        $weights = [];
        foreach ($kriterias as $c) {
            $weights[$c->kode] = $totalWeight > 0
                ? ($c->bobot / $totalWeight)
                : (1 / $kriterias->count());
        }

        // STEP 1 & 2: Hitung pembagi akar kuadrat jumlah kuadrat per kriteria: sqrt(sum(x_ij^2))
        $divisors = [];
        foreach ($kriterias as $c) {
            $col = $c->kolom_db;
            $sumSquares = $motors->sum(function ($motor) use ($col) {
                $val = (float) $motor->{$col};
                return $val * $val;
            });
            $divisors[$c->kode] = sqrt($sumSquares);
        }

        // Susun Matriks X (raw), Matriks R (norm), dan Matriks Y (weighted)
        $matrix = [];
        foreach ($motors as $motor) {
            $raw = [];
            $norm = [];
            $weighted = [];

            foreach ($kriterias as $c) {
                $kode = $c->kode;
                $col = $c->kolom_db;

                $x = (float) $motor->{$col};
                $r = $divisors[$kode] > 0 ? ($x / $divisors[$kode]) : 0.0;
                $y = $r * $weights[$kode];

                $raw[$kode] = $x;
                $norm[$kode] = $r;
                $weighted[$kode] = $y;
            }

            $matrix[] = [
                'motor'    => $motor,
                'raw'      => $raw,
                'norm'     => $norm,
                'weighted' => $weighted,
            ];
        }

        // STEP 4: Tentukan Solusi Ideal Positif (A+) dan Solusi Ideal Negatif (A-)
        $idealPlus = [];
        $idealMinus = [];

        foreach ($kriterias as $c) {
            $kode = $c->kode;
            $columnValues = array_map(fn($row) => $row['weighted'][$kode], $matrix);

            if ($c->tipe === 'benefit') {
                // Benefit: A+ = nilai terbesar, A- = nilai terkecil
                $idealPlus[$kode]  = max($columnValues);
                $idealMinus[$kode] = min($columnValues);
            } else {
                // Cost: A+ = nilai terkecil, A- = nilai terbesar
                $idealPlus[$kode]  = min($columnValues);
                $idealMinus[$kode] = max($columnValues);
            }
        }

        // STEP 5 & 6: Hitung Jarak Euclidean (D+, D-) dan Nilai Preferensi (Vi)
        $results = [];
        foreach ($matrix as $row) {
            $sumDistPlus = 0.0;
            $sumDistMinus = 0.0;

            foreach ($kriterias as $c) {
                $kode = $c->kode;
                $y = $row['weighted'][$kode];

                $sumDistPlus  += pow($y - $idealPlus[$kode], 2);
                $sumDistMinus += pow($y - $idealMinus[$kode], 2);
            }

            $dPlus  = sqrt($sumDistPlus);
            $dMinus = sqrt($sumDistMinus);
            $denominator = $dPlus + $dMinus;

            // Rumus Vi = D- / (D- + D+)
            $preferenceValue = $denominator > 0 ? ($dMinus / $denominator) : 0.0;

            $results[] = [
                'motor'    => $row['motor'],
                'raw'      => $row['raw'],
                'norm'     => array_map(fn($v) => round($v, 4), $row['norm']),
                'weighted' => array_map(fn($v) => round($v, 4), $row['weighted']),
                'd_plus'   => round($dPlus, 4),
                'd_minus'  => round($dMinus, 4),
                'skor'     => round($preferenceValue, 4),
                'skor_raw' => $preferenceValue, // presisi penuh untuk sorting akurat
            ];
        }

        // Urutkan peringkat dari Nilai Preferensi (Vi) tertinggi ke terendah
        usort($results, fn($a, $b) => $b['skor_raw'] <=> $a['skor_raw']);

        foreach ($results as $index => &$item) {
            $item['rank'] = $index + 1;
            unset($item['skor_raw']);
        }

        return [
            'results'  => $results,
            'criteria' => $kriterias,
            'divisors' => array_map(fn($v) => round($v, 4), $divisors),
            'weights'  => array_map(fn($v) => round($v, 4), $weights),
            'ideal'    => [
                'plus'  => array_map(fn($v) => round($v, 4), $idealPlus),
                'minus' => array_map(fn($v) => round($v, 4), $idealMinus),
            ],
        ];
    }
}