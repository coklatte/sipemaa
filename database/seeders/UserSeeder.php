<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sipema.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'jabatan' => 'Administrator Sistem',
            'username' => 'admin',
        ]);

        // Kajur
        User::create([
            'name' => 'Ketua Jurusan TI',
            'email' => 'kajur@sipema.com',
            'password' => Hash::make('password'),
            'role' => 'kajur',
            'jabatan' => 'Ketua Jurusan Teknik Informatika',
            'username' => 'kajur_ti',
        ]);

        // Mahasiswa
        User::create([
            'name' => 'Indah Nurhayati',
            'email' => 'indah@sipema.com',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'jabatan' => null,
            'username' => 'indah123',
        ]);

        User::create([
            'name' => 'Budi Prasetyo',
            'email' => 'budi@sipema.com',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'jabatan' => null,
            'username' => 'budi456',
        ]);

        User::create([
            'name' => 'Siti Aisyah',
            'email' => 'siti@sipema.com',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'jabatan' => null,
            'username' => 'siti789',
        ]);

        // Akun mahasiswa @polmed.ac.id
        User::create([
            'name' => 'Mahasiswa Polmed',
            'email' => 'mahasiswa1@polmed.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'jabatan' => null,
            'username' => 'mhs_polmed',
            'prodi' => 'Teknik Informatika',
        ]);

        // Akun admin @polmed.ac.id
        User::create([
            'name' => 'Admin Polmed',
            'email' => 'admin@polmed.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'jabatan' => 'Administrator Sistem',
            'username' => 'admin_polmed',
            'prodi' => null,
        ]);

        // Akun kajur @polmed.ac.id
        User::create([
            'name' => 'Ketua Jurusan TI',
            'email' => 'kajur@polmed.ac.id',
            'password' => Hash::make('password'),
            'role' => 'kajur',
            'jabatan' => 'Ketua Jurusan Teknik Informatika',
            'username' => 'kajur_ti',
            'prodi' => null,
        ]);
    }
}
