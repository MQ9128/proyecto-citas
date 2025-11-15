@extends('layouts.app')

@section('title', 'Doctores disponibles')

@section('content')
<h1 class="mb-4">Doctores disponibles</h1>

<div class="row">
    @foreach ($doctors as $doctor)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title">{{ $doctor->name }}</h4>
                    <p class="text-muted">{{ $doctor->specialty->name }}</p>

                    <a href="{{ route('public.doctor.show', $doctor->slug) }}" 
                       class="btn btn-primary">
                        Ver disponibilidad
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection