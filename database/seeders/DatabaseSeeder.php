<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

// 👉 AdminSeeder import
use Database\Seeders\AdminSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default Laravel user factory (optional)
        // Uncomment only if you are using users table
        /*
        \App\Models\User::factory(10)->create();
        */

        // 🔑 Create default Admin
        $this->call(AdminSeeder::class);
    }
}
