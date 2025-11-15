<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\SpecialtySeeder;
use Database\Seeders\DoctorSeeder;
use Database\Seeders\DoctorAvailabilitySeeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        //User::factory()->create([
          //  'name' => 'Test User',
           // 'email' => 'test@example.com',
        //]);

        // Ejecuta el seeder de Specialties
        $this->call([
            SpecialtySeeder::class,
            DoctorSeeder::class,
            DoctorAvailabilitySeeder::class,
        ]);
            
    }
}
