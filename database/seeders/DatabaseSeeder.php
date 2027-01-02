<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo accounts use a public example password. Never create them outside
        // local/testing, even when the full seeder is run during deployment.
        if (app()->environment(['local', 'testing'])) {
            User::firstOrCreate(
                ['email' => 'admin@debarba.test'],
                ['name' => 'Admin De Barba', 'phone' => '080000000000', 'password' => 'password123', 'role' => 'admin'],
            );

            User::firstOrCreate(
                ['email' => 'customer@debarba.test'],
                ['name' => 'Pelanggan Demo', 'phone' => '081234567890', 'password' => 'password123', 'role' => 'customer'],
            );
        }

        foreach ([
            ['name' => 'Classic Haircut', 'description' => 'Potongan rambut klasik dan rapi.', 'price' => 35000, 'duration_minutes' => 30],
            ['name' => 'Fade Haircut', 'description' => 'Potongan fade modern.', 'price' => 45000, 'duration_minutes' => 40],
            ['name' => 'Haircut + Wash', 'description' => 'Potong rambut dan keramas.', 'price' => 55000, 'duration_minutes' => 50],
        ] as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service + ['is_active' => true]);
        }

        foreach (['Andi', 'Bima', 'Candra'] as $name) {
            Barber::firstOrCreate(['name' => $name], ['is_active' => true]);
        }
    }
}
