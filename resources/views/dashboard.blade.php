@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4">📊 Panel de Control</h1>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Estudiantes</h5>
                <p class="card-text fs-3">{{ $estudiantesCount }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Docentes</h5>
                <p class="card-text fs-3">{{ $docentesCount }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Asignaturas</h5>
                <p class="card-text fs-3">{{ $asignaturasCount }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-danger shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Horarios</h5>
                <p class="card-text fs-3">{{ $horariosCount }}</p>
            </div>
        </div>
    </div>
</div>

<hr class="my-4">

<div class="text-center">
    <a href="{{ route('horarios.index') }}" class="btn btn-dark">Ver Horarios ➡️</a>
</div>
@endsection
