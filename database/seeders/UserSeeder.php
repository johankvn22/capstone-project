<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'raka',
            'username' => 'rakafebriansy',
            'email' => 'raka@example.com',
            'nomor_telepon' => '08123456789',
            'password' => '123456',
            'grup' => 'pemilik_kos'
        ]);
        User::create([
            'nama' => 'nabila',
            'username' => 'nab_nabila',
            'nomor_telepon' => '085674443212',
            'email' => 'nab@example.com',
            'password' => '123456',
            'grup' => 'admin'
        ]);
        User::create([
            'nama' => 'amanda',
            'username' => 'ma_ndaa',
            'nomor_telepon' => '085674443211',
            'email' => 'manda@example.com',
            'password' => '123456',
            'grup' => 'overkos'
        ]);
    }
}
