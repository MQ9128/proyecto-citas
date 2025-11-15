<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorAvailabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                // Lunes (1) a Viernes (5)
        $weekdays = [1, 2, 3, 4, 5];

        // Para los doctores con ids: 1, 2 y 3
        $doctorIds = [1, 2, 3];

        foreach ($doctorIds as $doctorId) {
            foreach ($weekdays as $day) {
                DB::table('doctor_availabilities')->insert([
                    'doctor_id' => $doctorId,
                    'weekday' => $day,      // 1–5 (Lunes a Viernes)
                    'start_time' => '08:00',
                    'end_time' => '17:00',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}   
