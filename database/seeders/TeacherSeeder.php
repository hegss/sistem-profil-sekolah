<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = database_path('seeders/data/teachers.csv');

        if (! File::exists($csvPath)) {
            $this->command->error("File CSV tidak ditemukan di: {$csvPath}");

            return;
        }

        $handle = fopen($csvPath, 'r');
        if ($handle === false) {
            $this->command->error('Gagal membuka file CSV.');

            return;
        }

        // Deteksi pemisah otomatis (koma atau titik koma dari Excel)
        $firstLine = fgets($handle);
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);

        // Baca baris pertama sebagai header dan bersihkan UTF-8 BOM jika ada
        $headers = fgetcsv($handle, 0, $delimiter);
        if (! $headers) {
            fclose($handle);

            return;
        }
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
        $headers = array_map(fn ($h) => strtolower(trim($h)), $headers);

        $count = 0;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            // Lewati baris kosong
            if (count($row) !== count($headers)) {
                continue;
            }

            $data = array_combine($headers, array_map('trim', $row));

            // Lewati jika kolom nama kosong
            if (empty($data['nama'] ?? $data['name'] ?? null)) {
                continue;
            }

            // Sesuaikan key di sebelah kiri dengan nama kolom di migrasi tabel `teachers`,
            // dan key di $data[...] dengan nama header di file CSV kamu.
            $name = $data['nama'] ?? $data['name'];
            $nip = ! empty($data['nip']) ? $data['nip'] : null;

            Teacher::updateOrCreate(
                // Kunci unik pengecekan agar tidak dobel (pakai NIP jika ada, atau nama)
                $nip ? ['nip' => $nip] : ['name' => $name],
                [
                    'name' => $name,
                    'photo' => $data['foto'] ?? $data['photo'] ?? null,
                    'position' => $data['jabatan'] ?? $data['position'] ?? null,
                ]
            );

            $count++;
        }

        fclose($handle);
        $this->command->info("Berhasil memproses {$count} data guru dari CSV.");
    }
}
