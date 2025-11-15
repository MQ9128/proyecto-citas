<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Appointment;
use Carbon\Carbon;


class PublicAppointmentController extends Controller
{
    // Mostrar el formulario para reservar cita
    public function create(Request $request)
    {
        $doctor = Doctor::where('slug', $request->doctor)->firstOrFail();

        $start = Carbon::parse($request->start);

        return view('public.appointments.create', compact('doctor', 'start'));
    }


    // Guardar cita
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'name' => 'required',
            'email' => 'required|email',
            'start_time' => 'required|date',
        ]);

        // validar colisiones
        $exists = Appointment::where('doctor_id', $request->doctor_id)
            ->where('start_time', $request->start_time)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Este horario ya fue reservado. Seleccione otro.');
        }

        Appointment::create([
            'doctor_id' => $request->doctor_id,
            'patient_name' => $request->name,
            'patient_email' => $request->email,
            'start_time' => $request->start_time,
            'status' => 'pending',
        ]);

        return redirect('/')->with('success', 'Cita creada correctamente. Te enviaremos un email.');
    }
}
