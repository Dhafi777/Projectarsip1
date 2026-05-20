<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IncomingLetter;
use App\Models\Disposition;
use Faker\Factory as Faker;

class IncomingLetterSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Inisiasi Faker dengan lokalisasi Bahasa Indonesia
        $faker = Faker::create('id_ID');

        // 2. Ambil semua ID jabatan dari tabel dispositions yang sudah kamu buat sebelumnya
        $dispositionIds = Disposition::pluck('id')->toArray();
        
        // Tambahkan opsi "null" ke dalam array agar data dummy terlihat natural 
        // (ada yang sudah didisposisi, ada yang masih kosong)
        $dispositionIds[] = null;

        // 3. Lakukan perulangan sebanyak 20 kali
        for ($i = 1; $i <= 20; $i++) {
            // Kita tetap menggunakan fungsi create() dari Model
            IncomingLetter::create([
                // Generate tanggal acak dari 1 bulan yang lalu sampai hari ini
                'tanggal_surat'  => $faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
                
                // Generate format nomor surat acak (misal: SURAT/123/2026)
                'nomor_surat'    => $faker->numerify('SURAT/###/2026'),
                
                // Pilih acak antara dua nilai enum ini
                'jenis_surat'    => $faker->randomElement(['Internal', 'Eksternal']),
                
                // Generate nama perusahaan acak sebagai pengirim
                'pengirim'       => $faker->company,
                
                // Generate kalimat acak berisi sekitar 6 kata untuk perihal
                'perihal'        => $faker->sentence(6),
                
                // Pilih ID jabatan secara acak dari array yang kita buat di atas
                'disposition_id' => $faker->randomElement($dispositionIds),
                
                // file_path tidak diisi (null) karena ini hanya data dummy teks
            ]);
        }
    }
}