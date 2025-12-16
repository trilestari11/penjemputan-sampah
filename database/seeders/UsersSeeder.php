<?php

namespace Database\Seeders;

use App\Models\Petugas;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Petugas
        $u = User::create([
            'name' => 'Petugas Satu',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);
        Petugas::create(['user_id' => $u->id, 'nama' => 'Petugas Satu']);

        // Warga
        $w = User::create([
            'name' => 'Warga Satu',
            'email' => 'warga@example.com',
            'password' => Hash::make('password'),
            'role' => 'warga',
        ]);
        Warga::create(['user_id' => $w->id, 'alamat' => 'Jl. Contoh No 1', 'no_hp' => '08123456789']);
    }
}
