<?php

namespace Database\Seeders;

use App\Models\Nilai;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NilaiSeeder extends Seeder
{
    public function run(): void
    {
        Nilai::create([
            'kode_nilai' => Str::uuid(),
            'nip_guru' => '197203051995012003',
            'nis_murid' => '1001',
            'kode_mata_pelajaran' => 'Matematika',
            'nilai' => 78,
            'predikat' => 'C',
            'semester' => 'Ganjil',
        ]);

        // Nilai::create([
        //     'kode_nilai' => Str::uuid(),
        //     'nip_guru' => '1234567890',
        //     'nis_murid' => '20210002',
        //     'kode_mata_pelajaran' => 'MTK01',
        //     'nilai' => 78.0,
        //     'predikat' => 'B',
        //     'semester' => 'Ganjil',
        // ]);

        // Nilai::create([
        //     'kode_nilai' => Str::uuid(),
        //     'nip_guru' => '0987654321',
        //     'nis_murid' => '20210001',
        //     'kode_mata_pelajaran' => 'BHS01',
        //     'nilai' => 90.0,
        //     'predikat' => 'A',
        //     'semester' => 'Ganjil',
        // ]);

        // Nilai::create([
        //     'kode_nilai' => Str::uuid(),
        //     'nip_guru' => '0987654321',
        //     'nis_murid' => '20210002',
        //     'kode_mata_pelajaran' => 'BHS01',
        //     'nilai' => 82.5,
        //     'predikat' => 'A-',
        //     'semester' => 'Ganjil',
        // ]);
    }
}