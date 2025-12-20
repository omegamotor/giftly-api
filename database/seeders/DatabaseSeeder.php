<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        if (app()->environment('local')) {
            $this->call([
                // Dev
                GiftSeeder::class
            ]);
        }else if (app()->environment('production')){
            $this->call([
                // Prod
            ]);
        }

        $this->call([
            // Dev or Prod
            UserSeeder::class
        ]);
    }
}
