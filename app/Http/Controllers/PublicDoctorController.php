<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\Appointment;
use Carbon\Carbon;



class PublicDoctorController extends Controller
{
        // Página principal: lista de doctores con horarios
    public function index()
    {
        $doctors = Doctor::with('specialty')->get();

        return view('public.doctors.index', compact('doctors'));
    }

    // Perfil del doctor + próximos espacios disponibles
    public function show($slug)
    {
        $doctor = Doctor::where('slug', $slug)->firstOrFail();

        // Obtener disponibilidad del médico
        $availability = DoctorAvailability::where('doctor_id', $doctor->id)->get();

        // Obtener próximos huecos disponibles
        $nextSlots = $this->generateNextAvailableSlots($doctor);

        return view('public.doctors.show', compact('doctor', 'availability', 'nextSlots'));
    }


    // Función que calcula los próximos 10 huecos disponibles para ese doctor
    private function generateNextAvailableSlots($doctor)
    {
        $slots = [];
        $today = Carbon::now();

        // disponibilidad del médico
        $availability = DoctorAvailability::where('doctor_id', $doctor->id)->get();

        // generar huecos por los próximos 7 días
        for ($i = 0; $i < 7; $i++) {

            $day = $today->copy()->addDays($i)->format('l'); // Monday, Tuesday...

            // Filtrar disponibilidad del día
            foreach ($availability as $a) {

                if ($a->day === $day) {

                    // generar intervalos cada 30 minutos
                    $start = Carbon::parse($a->start_time)->setDateFrom($today)->addDays($i);
                    $end = Carbon::parse($a->end_time)->setDateFrom($today)->addDays($i);

                    while ($start < $end) {

                        // Verificar si el slot está libre
                        $exists = Appointment::where('doctor_id', $doctor->id)
                            ->where('start_time', $start)
                            ->exists();

                        if (!$exists) {
                            $slots[] = $start->copy();
                        }

                        $start->addMinutes(30);
                    }
                }
            }
        }

        return array_slice($slots, 0, 10); // solo 10 huecos
    }
}
