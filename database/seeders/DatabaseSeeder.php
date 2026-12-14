<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call(UsersTableSeeders::class);
        \App\Models\User::factory(10)->create();  // Fixed: APP -> App

        // Seed all permission definitions
        $this->call(PermissionSeeder::class);

        // Or better yet, use the imported class at the top:
        // User::factory(10)->create();

        //User::factory()->create([
        //  'name' => 'Test User',
        //  'email' => 'test@example.com',
        //]);
    }
}
