<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecialtySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('specialties')->insert([
            'name' => 'Cirugía General',
            'slug' => 'cirugia-general',
            'description' => 'Atención quirúrgica general',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
