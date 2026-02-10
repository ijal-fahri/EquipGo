<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'password' => Hash::make('12345678'),
            'nama'     => 'Administrator Utama',
            'role'     => 1, 
        ]);

        User::create([
            'username' => 'petugas',
            'password' => Hash::make('12345678'),
            'nama'     => 'Petugas',
            'role'     => 2, 
        ]);

        User::create([
            'username' => 'peminjam',
            'password' => Hash::make('12345678'),
            'nama'     => 'Peminjam',
            'role'     => 3, 
        ]);
    }
}
