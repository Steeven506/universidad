@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4" style="background: linear-gradient(135deg, #0d1b26 0%, #1e3c72 50%, #2a5298 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light me-3 rounded-pill">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>
                    <div>
                        <h1 class="text-white fw-bold mb-1">
                            <i class="fas fa-users me-2"></i>Gestión de Usuarios
                        </h1>
                        <p class="text-white-50 mb-0">Administra roles y permisos de usuarios</p>
                    </div>
                </div>
                <div class="text-white">
                    <i class="far fa-calendar-alt me-2"></i>{{ date('d/m/Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-lg" style="border-radius: 20px;">
        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 15px;">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 15px;">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 15px;">
                    <i class="fas fa-info-circle me-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Rol</th>
                                    <th>Fecha de Registro</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usuarios as $usuario)
                                    <tr>
                                        <td>{{ $usuario->id }}</td>
                                        <td>{{ $usuario->name }}</td>
                                        <td>{{ $usuario->email }}</td>
                                        <td>
                                            <span class="badge {{ $usuario->isAdmin() ? 'bg-danger' : 'bg-primary' }}">
                                                {{ $usuario->role->name }}
                                            </span>
                                        </td>
                                        <td>{{ $usuario->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-sm rounded-pill shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none;" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $usuario->id }}" data-bs-toggle="tooltip" title="Editar usuario">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                @if(!$usuario->isAdmin())
                                                    <button class="btn btn-sm rounded-pill shadow-sm" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); color: #8b4513; border: none;" data-bs-toggle="modal" data-bs-target="#changeRoleModal{{ $usuario->id }}" data-bs-toggle="tooltip" title="Cambiar rol">
                                                        <i class="fas fa-user-tag"></i>
                                                    </button>
                                                    <form action="{{ route('admin.usuarios.destroy', $usuario) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm rounded-pill shadow-sm" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); color: #dc3545; border: none;" onclick="return confirm('¿Estás seguro de eliminar este usuario?')" data-bs-toggle="tooltip" title="Eliminar usuario">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No hay usuarios registrados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        
                        {{ $usuarios->links() }}
                    </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para editar usuario -->
@foreach($usuarios as $usuario)
<div class="modal fade" id="editUserModal{{ $usuario->id }}" tabindex="-1" aria-labelledby="editUserModalLabel{{ $usuario->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel{{ $usuario->id }}">Editar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $usuario->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $usuario->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Rol</label>
                        <select class="form-select" id="role" name="role_id" {{ $usuario->isAdmin() ? 'disabled' : '' }}>
                            @foreach(\App\Models\Role::all() as $role)
                                <option value="{{ $role->id }}" {{ $usuario->role_id == $role->id ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Modal para cambiar rol con contraseña especial -->
@foreach($usuarios as $usuario)
<div class="modal fade" id="changeRoleModal{{ $usuario->id }}" tabindex="-1" aria-labelledby="changeRoleModalLabel{{ $usuario->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="changeRoleModalLabel{{ $usuario->id }}">
                    <i class="fas fa-exclamation-triangle me-2"></i>Cambiar Rol de Usuario
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.usuarios.change-role', $usuario) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-shield-alt me-2"></i>
                        <strong>¡Acción sensible!</strong> Para cambiar el rol de este usuario, debes ingresar la contraseña de administrador especial.
                    </div>
                    
                    <div class="card mb-3">
                        <div class="card-body">
                            <h6 class="card-title">Usuario: <strong>{{ $usuario->name }}</strong></h6>
                            <p class="card-text">
                                <span class="badge bg-primary">Rol actual: {{ $usuario->role->name }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="role_id{{ $usuario->id }}" class="form-label">Nuevo Rol</label>
                        <select class="form-select" id="role_id{{ $usuario->id }}" name="role_id" required>
                            <option value="">Seleccionar nuevo rol...</option>
                            @foreach(\App\Models\Role::all() as $role)
                                <option value="{{ $role->id }}" {{ $usuario->role_id == $role->id ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="admin_password{{ $usuario->id }}" class="form-label">
                            <i class="fas fa-lock me-1"></i>Contraseña de Administrador
                        </label>
                        <input type="password" class="form-control" id="admin_password{{ $usuario->id }}" name="admin_password" 
                               placeholder="Ingresa la contraseña especial..." required>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>Necesitas la contraseña especial para realizar cambios de rol.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-user-tag me-1"></i>Cambiar Rol
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<style>
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
    }
    
    .table th {
        border-bottom: 2px solid #e9ecef;
        font-weight: 600;
        color: #495057;
    }
    
    .badge {
        border-radius: 10px;
        font-weight: 500;
    }
    
    .modal-content {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .modal-header {
        border-radius: 20px 20px 0 0;
        border-bottom: 1px solid #e9ecef;
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid #e1e5e9;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .alert {
        border: none;
    }
    
    .table-responsive {
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    
    @media (max-width: 768px) {
        .d-flex.gap-2 {
            flex-direction: column;
            gap: 0.5rem !important;
        }
        
        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }
    }
</style>

@endsection
