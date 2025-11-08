@extends('layouts.app')

@section('content')
<div class="py-4">
    <h1 class="h3 mb-4">➕ Nueva Asignatura</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.asignaturas.store') }}" method="POST" class="card p-4 shadow-sm border-0">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">Nombre Asignatura</label>
            <input type="text" name="nombre_asignatura" class="form-control" value="{{ old('nombre_asignatura') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Créditos</label>
            <input type="number" name="creditos" class="form-control" value="{{ old('creditos') }}" required>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.asignaturas.index') }}" class="btn btn-secondary">⬅️ Volver</a>
            <button type="submit" class="btn btn-success">💾 Guardar</button>
        </div>
    </form>
</div>
@endsection


