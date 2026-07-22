<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Memasukkan data awal (seeding) untuk akun Admin Marketplace
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // Mencegah duplikasi data jika seeder dijalankan ulang
            [
                'name'     => 'Admin Marketplace',
                'email'    => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}