<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {


        // Admin users
        $adminUsers = [
            [
                'username' => 'admin',
                'password' => 'password',
                'role'     => 'admin',
            ],
        ];

        foreach ($adminUsers as $admin) {
            User::updateOrCreate(
                ['username' => $admin['username']], // kriteria unik
                $admin                                 // kolom yang di‑update/isi
            );
        }
        // Guru users
        $guruUsernames = [
            '196504121990031002',
            '198107252005012003',
            '199001152010012005',
            '199208172015031001',
            '199503062018011001',
            '196811221990091009',
            '197609111996071007',
            '197203051995012003',
            '198108101998022004',
            '198511221999032005',
            '197911011996042006',
            '198910151997052007',
            '197706301994062008',
            '198003101995072009',
        ];

        foreach ($guruUsernames as $username) {
            User::create([
                'username' => $username,
                'password' => 'password',
                'role'     => 'guru'
            ]);
        }

        // Murid users
        for ($i = 1; $i <= 45; $i++) {
            User::create([
                'username' => '10' . $i,
                'password' => 'password',
                'role'     => 'murid'
            ]);
        }
    }
}
