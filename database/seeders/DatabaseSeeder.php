<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Distributor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
        ]);

        User::create([
            'name' => 'User Demo',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user1234'),
            'point' => 100,
        ]);

        Distributor::create([
            'nama_distributor' => 'Distributor 1',
            'kota' => 'Kota A',
            'provinsi' => 'Provinsi A',
            'kontak' => '081234567890',
            'email' => 'distributor1@gmail.com',
        ]);
    }
}