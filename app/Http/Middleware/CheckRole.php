<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle($request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            // Si no está autenticado, redirigir al login con mensaje
            return redirect()->route('login')->with('error', 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.');
        }

        $user = auth()->user();
        
        // Verificar si el usuario tiene alguno de los roles permitidos
        foreach ($roles as $role) {
            if ($role === 'admin' && $user->isAdmin()) {
                return $next($request);
            }
            
            if ($role === 'secretaria' && $user->isSecretaria()) {
                return $next($request);
            }
            
            if ($role === 'estudiante' && $user->isEstudiante()) {
                return $next($request);
            }
            
            if ($role === 'docente' && $user->isDocente()) {
                return $next($request);
            }
        }

        // Si está autenticado pero no tiene el rol correcto, redirigir a su dashboard
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'No tienes permiso para acceder a esa página.');
        }
        
        if ($user->isSecretaria()) {
            return redirect()->route('secretaria.dashboard')->with('error', 'No tienes permiso para acceder a esa página.');
        }
        
        if ($user->isDocente()) {
            return redirect()->route('docente.horario')->with('error', 'No tienes permiso para acceder a esa página.');
        }
        
        return redirect()->route('estudiante.horario')->with('error', 'No tienes permiso para acceder a esa página.');
    }
}
