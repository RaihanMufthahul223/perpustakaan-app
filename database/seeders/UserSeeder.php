<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama_lengkap' => 'Ahmad Fauzi',
                'password' => 'password',
                'role' => 'admin',
            ],
        );

        User::updateOrCreate(
            ['username' => 'kepsek'],
            [
                'nama_lengkap' => 'Dra. Siti Aminah, M.Pd.',
                'password' => 'password',
                'role' => 'kepsek',
            ],
        );
    }
}
