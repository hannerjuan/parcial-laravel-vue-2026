<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Venue;
use App\Models\Event;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
 
        User::create([
            'name' => 'Admin',
            'email' => 'admin@parcial.com',
            'password' => bcrypt('password123')
        ]);


        Venue::create([
            'venue_name' => 'Sede Principal',
            'venue_address' => 'Calle 123',
            'venue_max_capacity' => 1000
        ]);


        $this->call([
            CategoriaSeeder::class,
        ]);

    
        Event::factory(10)->create();
    }
}