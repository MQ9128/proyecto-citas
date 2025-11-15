@extends('layouts.app')

@section('title', 'Reservar cita')

@section('content')
<h2 class="mb-4">Reservar cita con {{ $doctor->name }}</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('public.appointments.store') }}" method="POST">
            @csrf

            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
            <input type="hidden" name="start_time" value="{{ $start }}">

            <div class="mb-3">
                <label class="form-label">Fecha y hora seleccionada:</label>
                <input type="text" class="form-control" value="{{ $start }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre completo</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <button class="btn btn-primary">Confirmar cita</button>
        </form>

    </div>
</div>
@endsection
