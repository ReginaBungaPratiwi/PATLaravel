<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MuridSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('murids')->insert([
            [
                'nis' => '1001',
                'nama' => 'Andi Saputra',
                'kelas' => 'XI RPL 1',
                'no_telp' => '089876543210',
                'jenis_kelamin' => 'Laki-laki',
                'tgl_lahir' => '2006-03-15',
                'username' => '101',
            ],
            [
                'nis' => '1002',
                'nama' => 'Budi Prakoso',
                'kelas' => 'XI RPL 1',
                'no_telp' => '089765432109',
                'jenis_kelamin' => 'Laki-laki',
                'tgl_lahir' => '2006-06-22',
                'username' => '102',
            ],
            [
                'nis' => '1003',
                'nama' => 'Cindy Amelia',
                'kelas' => 'XI RPL 1',
                'no_telp' => '089654321098',
                'jenis_kelamin' => 'Perempuan',
                'tgl_lahir' => '2006-08-19',
                'username' => '103',
            ],
            [
                'nis' => '1016',
                'nama' => 'Putri Ayu',
                'kelas' => 'XI RPL 2',
                'no_telp' => '088321098765',
                'jenis_kelamin' => 'Perempuan',
                'tgl_lahir' => '2006-08-28',
                'username' => '1016',
            ],
            [
                'nis' => '1017',
                'nama' => 'Qory Amalia',
                'kelas' => 'XI RPL 2',
                'no_telp' => '088210987654',
                'jenis_kelamin' => 'Perempuan',
                'tgl_lahir' => '2006-09-14',
                'username' => '1017',
            ],
            [
                'nis' => '1018',
                'nama' => 'Rian Kurniawan',
                'kelas' => 'XI RPL 2',
                'no_telp' => '088109876543',
                'jenis_kelamin' => 'Laki-laki',
                'tgl_lahir' => '2006-07-07',
                'username' => '1018',
            ],
            [
                'nis' => '1031',
                'nama' => 'Evan Yulianto',
                'kelas' => 'XI RPL 3',
                'no_telp' => '086876543210',
                'jenis_kelamin' => 'Laki-laki',
                'tgl_lahir' => '2006-01-20',
                'username' => '1031',
            ],
            [
                'nis' => '1032',
                'nama' => 'Fira Nurhaliza',
                'kelas' => 'XI RPL 3',
                'no_telp' => '086765432109',
                'jenis_kelamin' => 'Perempuan',
                'tgl_lahir' => '2006-04-08',
                'username' => '1032',
            ],
            [
                'nis' => '1033',
                'nama' => 'Galih Permadi',
                'kelas' => 'XI RPL 3',
                'no_telp' => '086654321098',
                'jenis_kelamin' => 'Laki-laki',
                'tgl_lahir' => '2006-06-02',
                'username' => '1033',
            ],
        ]);
    }
}
