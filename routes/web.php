<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\AsignaturaController;
use App\Http\Controllers\AdminHorarioController;
use App\Http\Controllers\SecretariaController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if (auth()->user()->isSecretaria()) {
            return redirect()->route('secretaria.dashboard');
        }
        if (auth()->user()->isDocente()) {
            return redirect()->route('docente.horario');
        }
        return redirect()->route('estudiante.horario');
    }
    return redirect()->route('login');
});

// Rutas de autenticación
require __DIR__.'/auth.php';

// Ruta de dashboard que redirige según el rol del usuario
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Rutas protegidas por autenticación
Route::middleware(['auth', 'verified'])->group(function () {
    // Rutas de perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Grupo de rutas para administradores
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
        
        // Gestión de Docentes
        Route::resource('docentes', DocenteController::class);
        
        // Gestión de Grupos
        Route::resource('groups', GroupController::class);
        
        // Gestión de Asignaturas
        Route::resource('asignaturas', AsignaturaController::class);
        Route::get('/asignaturas/{asignatura}/docentes', [AsignaturaController::class, 'asignarDocentes'])->name('asignaturas.asignar-docentes');
        Route::post('/asignaturas/{asignatura}/docentes', [AsignaturaController::class, 'guardarDocentes'])->name('asignaturas.guardar-docentes');
        
        // Gestión de Horarios
        Route::resource('horarios', AdminHorarioController::class);
        
        // Gestión de Usuarios
        Route::get('/usuarios', [AdminUserController::class, 'index'])->name('usuarios');
        Route::put('/usuarios/{user}', [AdminUserController::class, 'update'])->name('usuarios.update');
        Route::post('/usuarios/{user}/change-role', [AdminUserController::class, 'changeRole'])->name('usuarios.change-role');
        Route::delete('/usuarios/{user}', [AdminUserController::class, 'destroy'])->name('usuarios.destroy');
    });

    // Rutas AJAX (disponibles para todos los usuarios autenticados)
    Route::get('/horarios/docentes', [HorarioController::class, 'getDocentes'])->name('horarios.docentes');
    Route::get('/groups/search', [GroupController::class, 'getGroups'])->name('groups.search');

    // Grupo de rutas para secretarias
    Route::middleware(['role:secretaria'])->prefix('secretaria')->name('secretaria.')->group(function () {
        Route::get('/dashboard', [SecretariaController::class, 'dashboard'])->name('dashboard');
        
        // Gestión de Horarios (solo para secretaria)
        Route::resource('horarios', AdminHorarioController::class);
    });

    // Grupo de rutas para estudiantes
    Route::middleware(['role:estudiante'])->prefix('estudiante')->name('estudiante.')->group(function () {
        Route::get('/horario', [HorarioController::class, 'index'])->name('horario');
        // Aquí puedes agregar más rutas de estudiante
    });

    // Grupo de rutas para docentes
    Route::middleware(['role:docente'])->prefix('docente')->name('docente.')->group(function () {
        Route::get('/horario', [HorarioController::class, 'horarioDocente'])->name('horario');
    });

    // Ruta de dashboard que redirige según el rol del usuario
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
});
