@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="text-white fw-bold mb-1">
                        <i class="fas fa-user-tie me-2"></i>Panel de Secretaría
                    </h1>
                    <p class="text-white-50 mb-0">Bienvenida, {{ Auth::user()->name }}</p>
                </div>
                <div class="text-white">
                    <i class="far fa-calendar-alt me-2"></i>{{ date('d/m/Y') }}
                </div>
            </div>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg h-100 stat-card" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 fw-semibold">Total de Horarios</p>
                            <h2 class="fw-bold mb-0" style="color: #f093fb;">{{ $totalHorarios }}</h2>
                            <small class="text-info"><i class="fas fa-calendar-check me-1"></i>Programados</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-lg h-100 stat-card" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 fw-semibold">Horarios Hoy</p>
                            <h2 class="fw-bold mb-0" style="color: #4facfe;">{{ $horariosHoy }}</h2>
                            <small class="text-primary"><i class="fas fa-clock me-1"></i>{{ date('l') }}</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-bolt me-2" style="color: #f093fb;"></i>Gestión de Horarios
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('secretaria.horarios.index') }}" class="text-decoration-none">
                                <div class="action-card p-4 text-center h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                    <div class="action-icon mb-3">
                                        <i class="fas fa-list fa-3x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2">Ver Horarios</h6>
                                    <p class="small mb-0 opacity-75">Lista completa</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('secretaria.horarios.create') }}" class="text-decoration-none">
                                <div class="action-card p-4 text-center h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                    <div class="action-icon mb-3">
                                        <i class="fas fa-plus-circle fa-3x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2">Asignar Horario</h6>
                                    <p class="small mb-0 opacity-75">Nuevo registro</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('secretaria.horarios.index') }}" class="text-decoration-none">
                                <div class="action-card p-4 text-center h-100" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                                    <div class="action-icon mb-3">
                                        <i class="fas fa-calendar-week fa-3x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2">Ver Calendario</h6>
                                    <p class="small mb-0 opacity-75">Vista semanal</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; background: rgba(255,255,255,0.95);">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-info-circle me-2" style="color: #f093fb;"></i>Información
                    </h6>
                    <p class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Como secretaria, puedes gestionar todos los horarios del sistema</p>
                    <p class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Puedes crear, editar y eliminar horarios de estudiantes</p>
                    <p class="mb-0"><i class="fas fa-check-circle text-success me-2"></i>Tienes acceso a la vista de calendario para mejor organización</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }
    
    .action-card {
        border-radius: 15px;
        color: white;
        transition: all 0.3s ease;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .action-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    }
    
    .action-icon {
        opacity: 0.9;
        transition: opacity 0.3s ease;
    }
    
    .action-card:hover .action-icon {
        opacity: 1;
        animation: bounce 0.6s ease;
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    @media (max-width: 768px) {
        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 20px;
        }
    }
</style>
@endsection
