@extends('layouts.app')

@section('title', $doctor->name)

@section('content')

<h2>{{ $doctor->name }}</h2>
<p class="text-muted">{{ $doctor->specialty->name }}</p>

<p>{{ $doctor->bio }}</p>

<hr>

<h4>Próximos horarios disponibles</h4>

@if(count($nextSlots) == 0)
    <p class="text-danger">No hay horarios disponibles los próximos días.</p>
@else
    <ul class="list-group">
        @foreach ($nextSlots as $slot)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $slot->format('Y-m-d H:i') }}

                <a href="{{ route('public.appointment.create', [
                    'doctor' => $doctor->slug,
                    'start' => $slot
                ]) }}" class="btn btn-sm btn-success">
                    Reservar
                </a>
            </li>
        @endforeach
    </ul>
@endif

@endsection