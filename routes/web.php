<?php

use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\AsignaturaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('horarios.index'); // 👈 redirige la página principal
});

Route::resource('estudiantes', EstudianteController::class);
Route::resource('docentes', DocenteController::class);
Route::resource('asignaturas', AsignaturaController::class);
Route::resource('horarios', HorarioController::class);

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
