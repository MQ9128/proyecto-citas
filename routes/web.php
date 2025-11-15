<?php

use App\Http\Controllers\PublicDoctorController;
use App\Http\Controllers\PublicAppointmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CalendarController;

// Página principal: lista de doctores + calendario
Route::get('/', [PublicDoctorController::class, 'index'])->name('public.home');

// Perfil del doctor con sus horarios
Route::get('/doctors/{slug}', [PublicDoctorController::class, 'show'])->name('public.doctor.show');

// Formulario para reservar cita
Route::get('/appointments/new', [PublicAppointmentController::class, 'create'])->name('public.appointments.create');

// Procesar la creación de la cita
Route::post('/appointments', [PublicAppointmentController::class, 'store'])->name('public.appointments.store');

//protegidas

Route::middleware(['auth'])->group(function () {

    // Panel de inicio
    Route::get('/home', [HomeController::class, 'index'])->name('panel.home');

    // Calendario por médico
    Route::get('/calendar', [CalendarController::class, 'index'])->name('panel.calendar');

    // CRUD de médicos
    Route::resource('/doctors', DoctorController::class);

    // CRUD de citas
    Route::resource('/appointments', AppointmentController::class);

    // Acciones especiales: aceptar / rechazar
    Route::post('/appointments/{slug}/accept', [AppointmentController::class, 'accept'])->name('appointments.accept');
    Route::post('/appointments/{slug}/reject', [AppointmentController::class, 'reject'])->name('appointments.reject');
});