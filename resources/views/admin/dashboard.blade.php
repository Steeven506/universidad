@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4" style="background: linear-gradient(135deg, #0d1b26 0%, #1e3c72 50%, #2a5298 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="text-white fw-bold mb-1">
                        <i class="fas fa-chart-line me-2"></i>Panel de Administración
                    </h1>
                    <p class="text-white-50 mb-0">Bienvenido, {{ Auth::user()->name }}</p>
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
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg h-100 stat-card" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 fw-semibold">Total de Usuarios</p>
                            <h2 class="fw-bold mb-0" style="color: #667eea;">{{ $totalUsuarios }}</h2>
                            <small class="text-success"><i class="fas fa-arrow-up me-1"></i>Activos</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg h-100 stat-card" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 fw-semibold">Estudiantes</p>
                            <h2 class="fw-bold mb-0" style="color: #4facfe;">{{ $totalEstudiantes }}</h2>
                            <small class="text-primary"><i class="fas fa-graduation-cap me-1"></i>Matriculados</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg h-100 stat-card" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 fw-semibold">Docentes</p>
                            <h2 class="fw-bold mb-0" style="color: #f093fb;">{{ $totalDocentes }}</h2>
                            <small class="text-info"><i class="fas fa-chalkboard-teacher me-1"></i>Profesores</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg h-100 stat-card" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 fw-semibold">Asignaturas</p>
                            <h2 class="fw-bold mb-0" style="color: #fa709a;">{{ $totalAsignaturas }}</h2>
                            <small class="text-warning"><i class="fas fa-book me-1"></i>Materias</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg h-100 stat-card" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 fw-semibold">Grupos</p>
                            <h2 class="fw-bold mb-0" style="color: #43e97b;">{{ $totalGrupos }}</h2>
                            <small class="text-success"><i class="fas fa-layer-group me-1"></i>{{ $gruposActivos }} Activos</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                            <i class="fas fa-layer-group"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg h-100 stat-card" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 fw-semibold">Horarios Totales</p>
                            <h2 class="fw-bold mb-0" style="color: #667eea;">{{ $totalHorarios }}</h2>
                            <small class="text-success"><i class="fas fa-calendar-check me-1"></i>Programados</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg h-100 stat-card" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 fw-semibold">Administradores</p>
                            <h2 class="fw-bold mb-0" style="color: #764ba2;">{{ $totalAdmins }}</h2>
                            <small class="text-info"><i class="fas fa-shield-alt me-1"></i>Gestores</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);">
                            <i class="fas fa-user-shield"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg h-100 stat-card" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 fw-semibold">Secretarias</p>
                            <h2 class="fw-bold mb-0" style="color: #00f2fe;">{{ $totalSecretarias }}</h2>
                            <small class="text-primary"><i class="fas fa-user-tie me-1"></i>Personal</small>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);">
                            <i class="fas fa-user-tie"></i>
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
                        <i class="fas fa-bolt me-2" style="color: #667eea;"></i>Acciones Rápidas
                    </h5>
                    <div class="row g-3">
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <a href="{{ route('admin.usuarios') }}" class="text-decoration-none">
                                <div class="action-card p-3 text-center h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <div class="action-icon mb-2">
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1 small">Gestionar Usuarios</h6>
                                    <p class="small mb-0 opacity-75">Administrar cuentas</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <a href="{{ route('admin.groups.index') }}" class="text-decoration-none">
                                <div class="action-card p-3 text-center h-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                                    <div class="action-icon mb-2">
                                        <i class="fas fa-layer-group fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1 small">Gestionar Grupos</h6>
                                    <p class="small mb-0 opacity-75">Organizar estudiantes</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <a href="{{ route('admin.docentes.index') }}" class="text-decoration-none">
                                <div class="action-card p-3 text-center h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                    <div class="action-icon mb-2">
                                        <i class="fas fa-chalkboard-teacher fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1 small">Gestionar Docentes</h6>
                                    <p class="small mb-0 opacity-75">Profesores y personal</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <a href="{{ route('admin.asignaturas.index') }}" class="text-decoration-none">
                                <div class="action-card p-3 text-center h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                    <div class="action-icon mb-2">
                                        <i class="fas fa-book fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1 small">Gestionar Asignaturas</h6>
                                    <p class="small mb-0 opacity-75">Materias y cursos</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <a href="{{ route('admin.horarios.index') }}" class="text-decoration-none">
                                <div class="action-card p-3 text-center h-100" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                                    <div class="action-icon mb-2">
                                        <i class="fas fa-calendar-alt fa-2x"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1 small">Gestionar Horarios</h6>
                                    <p class="small mb-0 opacity-75">Programación académica</p>
                                </div>
                            </a>
                        </div>
                    </div>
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
