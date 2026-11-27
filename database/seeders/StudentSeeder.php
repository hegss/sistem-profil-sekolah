<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = database_path('seeders/data/students.csv');

        if (! file_exists($csvPath)) {
            $this->command->error("File CSV tidak ditemukan di: {$csvPath}");

            return;
        }

        // Deteksi otomatis pemisah CSV (',' atau ';' dari Excel Indonesia)
        $handle = fopen($csvPath, 'r');
        $firstLine = fgets($handle);
        $delimiter = str_contains($firstLine, ';') ? ';' : ',';
        rewind($handle);

        $header = fgetcsv($handle, 0, $delimiter);

        // Bersihkan karakter BOM UTF-8 jika ada pada kolom pertama
        if (isset($header[0])) {
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        }
        $header = array_map(fn ($h) => strtolower(trim($h)), $header);

        $batch = [];
        $batchSize = 200; // Kirim 200 baris per query agar sangat cepat ke Supabase
        $totalProcessed = 0;
        $now = now()->toDateTimeString();

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count($row) !== count($header)) {
                continue;
            }

            $record = array_combine($header, array_map('trim', $row));

            $nisn = $record['nisn'] ?? '';
            $name = $record['name'] ?? $record['nama'] ?? '';
            $mothersName = $record['mothers_name'] ?? $record['nama_ibu'] ?? '-';

            // Lewati baris jika NISN atau Nama kosong
            if ($nisn === '' || $name === '') {
                continue;
            }

            // Pastikan NISN 10 digit jika angka 0 di depan sempat terpotong Excel
            if (ctype_digit($nisn) && strlen($nisn) < 10) {
                $nisn = str_pad($nisn, 10, '0', STR_PAD_LEFT);
            }

            $batch[] = [
                'nisn' => $nisn,
                'name' => $name,
                'mothers_name' => $mothersName,
                'is_active' => DB::raw('true'),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) >= $batchSize) {
                // insertOrIgnore mencegah error jika ada NISN yang sama di CSV atau database
                DB::table('students')->insertOrIgnore($batch);
                $totalProcessed += count($batch);
                $batch = [];
            }
        }

        if (! empty($batch)) {
            DB::table('students')->insertOrIgnore($batch);
            $totalProcessed += count($batch);
        }

        fclose($handle);

        $this->command->info("Selesai! {$totalProcessed} baris data siswa telah diproses ke database.");
    }
}
