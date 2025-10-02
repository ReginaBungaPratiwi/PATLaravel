<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MataPelajaran;

class MataPelajaranSeeder extends Seeder
{
    public function run()
    {
        $mataPelajarans = [
            ['kode' => 'MTK',  'mata_pelajaran' => 'Matematika'],
            ['kode' => 'BIN',  'mata_pelajaran' => 'Bahasa Indonesia'],
            ['kode' => 'BIG',  'mata_pelajaran' => 'Bahasa Inggris'],
            ['kode' => 'PWEB', 'mata_pelajaran' => 'Pemrograman Web'],
            ['kode' => 'BADA', 'mata_pelajaran' => 'Basis Data'],
            ['kode' => 'PAI',  'mata_pelajaran' => 'Pendidikan Agama Islam'],
            ['kode' => 'PKN',  'mata_pelajaran' => 'Pendidikan Kewarganegaraan'],
        ];

        foreach ($mataPelajarans as $mataPelajaran) {
            MataPelajaran::create($mataPelajaran);
        }
    }
}