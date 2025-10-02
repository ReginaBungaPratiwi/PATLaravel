<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('gurus')->insert([
            [
                'nip' => '196504121990031002',
                'nama' => 'Budi Santoso S.Pd',
                'email' => 'budi.santoso@smk.ac.id',
                'no_telp' => '081234567890',
                'jenis_kelamin' => 'L',
                'tgl_lahir' => '1965-04-12',
                'username' => '196504121990031002',
                'mata_pelajaran' => 'Matematika',
            ],
            [
                'nip' => '196811221990091009',
                'nama' => 'H. Syamsul Arifin, S.Ag',
                'email' => 'syamsul.arifin@smk.ac.id',
                'no_telp' => '081234567898',
                'jenis_kelamin' => 'L',
                'tgl_lahir' => '1968-11-22',
                'username' => '196811221990091009',
                'mata_pelajaran' => 'Pendidikan Agama Islam',
            ],
            [
                'nip' => '197609111996071007',
                'nama' => 'Hj. Nurhayati, S.Pd, M.Pd',
                'email' => 'nurhayati@smk.ac.id',
                'no_telp' => '081234567896',
                'jenis_kelamin' => 'P',
                'tgl_lahir' => '1976-09-11',
                'username' => '197609111996071007',
                'mata_pelajaran' => 'Pendidikan Kewarganegaraan',
            ],
            [
                'nip' => '198107252005012003',
                'nama' => 'Siti Rahayu S.Pd',
                'email' => 'siti.rahayu@smk.ac.id',
                'no_telp' => '081345678901',
                'jenis_kelamin' => 'L',
                'tgl_lahir' => '1981-07-25',
                'username' => '198107252005012003',
                'mata_pelajaran' => 'Bahasa Indonesia',
            ],
            [
                'nip' => '199001152010012005',
                'nama' => 'H. Dewi Lestari, S.Pd',
                'email' => 'dewi.lestari@smk.ac.id',
                'no_telp' => '081456789012',
                'jenis_kelamin' => 'P',
                'tgl_lahir' => '1990-01-15',
                'username' => '199001152010012005',
                'mata_pelajaran' => 'Bahasa Inggris',
            ],
            [
                'nip' => '199208172015031001',
                'nama' => 'Drs. Ahmad Hidayat S.T',
                'email' => 'ahmad.hidayat@smk.ac.id',
                'no_telp' => '081567890123',
                'jenis_kelamin' => 'L',
                'tgl_lahir' => '1992-08-17',
                'username' => '199208172015031001',
                'mata_pelajaran' => 'Pemrograman Web',
            ],
            [
                'nip' => '199503062018011001',
                'nama' => 'Rina Fitriani, S.Kom',
                'email' => 'rina.fitriani@smk.ac.id',
                'no_telp' => '081678901234',
                'jenis_kelamin' => 'P',
                'tgl_lahir' => '1995-03-06',
                'username' => '199503062018011001',
                'mata_pelajaran' => 'Basis Data',
            ],
        ]);
    }
}
