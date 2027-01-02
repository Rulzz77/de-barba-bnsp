<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_seeder_does_not_create_demo_accounts_or_sample_catalog(): void
    {
        $this->app->instance('env', 'production');

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseMissing('users', ['email' => 'admin@debarba.test']);
        $this->assertDatabaseMissing('users', ['email' => 'customer@debarba.test']);
        $this->assertDatabaseCount('services', 0);
        $this->assertDatabaseCount('barbers', 0);
    }

    public function test_local_seeder_creates_demo_accounts_and_sample_catalog_without_overwriting_existing_service_data(): void
    {
        $this->app->instance('env', 'local');

        Service::create([
            'name' => 'Classic Haircut',
            'description' => 'Harga yang sudah diatur admin.',
            'price' => 99000,
            'duration_minutes' => 45,
            'is_active' => false,
        ]);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'admin@debarba.test', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'customer@debarba.test', 'role' => 'customer']);
        $this->assertDatabaseHas('services', [
            'name' => 'Classic Haircut',
            'price' => 99000,
            'duration_minutes' => 45,
            'is_active' => 0,
        ]);
        $this->assertDatabaseHas('barbers', ['name' => 'Andi']);
    }
}
