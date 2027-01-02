<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya akun admin demo lokal yang dibuat otomatis.
        // Data layanan dan barber sengaja dikosongkan agar diisi oleh pemilik.
        if (!app()->environment(['local', 'testing'])) {
            return;
        }

        User::firstOrCreate(
            ['email' => 'admin@debarba.test'],
            ['name' => 'Admin De Barba', 'phone' => '080000000000', 'password' => 'password123', 'role' => 'admin'],
        );
    }
}
