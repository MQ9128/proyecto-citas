<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('doctors')->insert([
            [
                'specialty_id' => 1,
                'name' => 'Dr. Juan Pérez',
                'slug' => 'juan-perez',
                'email' => 'juan.perez@example.com',
                'phone' => '3001112233',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'specialty_id' => 1,
                'name' => 'Dra. Ana Martínez',
                'slug' => 'ana-martinez',
                'email' => 'ana.martinez@example.com',
                'phone' => '3002223344',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'specialty_id' => 1,
                'name' => 'Dr. Carlos Gómez',
                'slug' => 'carlos-gomez',
                'email' => 'carlos.gomez@example.com',
                'phone' => '3003334455',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],]);}
}