<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_seeder_does_not_create_demo_accounts_or_catalog_data(): void
    {
        $this->app->instance('env', 'production');

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseMissing('users', ['email' => 'admin@debarba.test']);
        $this->assertDatabaseMissing('users', ['email' => 'customer@debarba.test']);
        $this->assertDatabaseCount('services', 0);
        $this->assertDatabaseCount('barbers', 0);
    }

    public function test_local_seeder_creates_only_an_admin_account_and_leaves_business_data_empty(): void
    {
        $this->app->instance('env', 'local');

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@debarba.test',
            'role' => 'admin',
        ]);
        $this->assertDatabaseMissing('users', ['email' => 'customer@debarba.test']);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('services', 0);
        $this->assertDatabaseCount('barbers', 0);
    }
}
