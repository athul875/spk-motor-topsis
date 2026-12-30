<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpkMotorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed 6 Kriteria Utama sesuai Dokumen Penelitian
        DB::table('kriterias')->truncate();
        DB::table('kriterias')->insert([
            [
                'kode'       => 'C1',
                'nama'       => 'Harga OTR Jakarta',
                'kolom_db'   => 'harga_otr',
                'tipe'       => 'cost',
                'bobot'      => 25.00,
                'satuan'     => 'Juta Rp',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode'       => 'C2',
                'nama'       => 'Efisiensi Konsumsi BBM',
                'kolom_db'   => 'konsumsi_bbm',
                'tipe'       => 'benefit',
                'bobot'      => 20.00,
                'satuan'     => 'km/L',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode'       => 'C3',
                'nama'       => 'Kapasitas Mesin',
                'kolom_db'   => 'kapasitas_mesin',
                'tipe'       => 'benefit',
                'bobot'      => 10.00,
                'satuan'     => 'cc',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode'       => 'C4',
                'nama'       => 'Tenaga Maksimal',
                'kolom_db'   => 'tenaga',
                'tipe'       => 'benefit',
                'bobot'      => 15.00,
                'satuan'     => 'HP',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode'       => 'C5',
                'nama'       => 'Berat Kendaraan',
                'kolom_db'   => 'berat',
                'tipe'       => 'cost',
                'bobot'      => 10.00,
                'satuan'     => 'kg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode'       => 'C6',
                'nama'       => 'Kesesuaian Kategori & Transmisi',
                'kolom_db'   => 'kesesuaian_kategori',
                'tipe'       => 'benefit',
                'bobot'      => 20.00,
                'satuan'     => 'Skor 1-5',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Import 108 Data Motor dari CSV
        $csvPath = database_path('seeders/data/Dataset SPK Motor Komuter Indonesia - Dataset_SPK_Motor_Komuter_Indonesia-v5.csv.csv');
        if (!file_exists($csvPath)) {
            $this->command->warn("File CSV tidak ditemukan di: {$csvPath}");
            return;
        }

        // Deteksi otomatis delimiter (, atau ;)
        $firstLine = fgets(fopen($csvPath, 'r'));
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        DB::table('motors')->truncate();
        $file = fopen($csvPath, 'r');
        fgetcsv($file, 0, $delimiter); // Lewati baris header

        $batch = [];
        while (($row = fgetcsv($file, 0, $delimiter)) !== false) {
            if (count($row) < 12 || empty(trim($row[0]))) {
                continue;
            }

            // Ubah koma desimal (misal "18,5") menjadi titik ("18.5") jika ada
            $toFloat = fn($val) => (float) str_replace(',', '.', trim($val));

            $batch[] = [
                'kode'                => trim($row[0]),
                'alternatif'          => trim($row[1]),
                'merek'               => trim($row[2]),
                'tahun'               => (int) trim($row[3]),
                'kategori'            => trim($row[4]),
                'klasifikasi_komuter' => trim($row[5]),
                'harga_otr'           => $toFloat($row[6]),
                'konsumsi_bbm'        => $toFloat($row[7]),
                'kapasitas_mesin'     => $toFloat($row[8]),
                'tenaga'              => $toFloat($row[9]),
                'berat'               => $toFloat($row[10]),
                'kesesuaian_kategori' => (int) trim($row[11]),
                'created_at'          => now(),
                'updated_at'          => now(),
            ];
        }
        fclose($file);

        // Insert per 50 baris agar aman untuk limit placeholder SQLite/MySQL
        foreach (array_chunk($batch, 50) as $chunk) {
            DB::table('motors')->insert($chunk);
        }

        $this->command->info('Berhasil mengimpor ' . count($batch) . ' data sepeda motor!');
    }
}
