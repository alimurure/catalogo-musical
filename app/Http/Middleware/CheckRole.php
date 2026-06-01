<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Manejar una solicitud entrante.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Si el usuario no ha iniciado sesión, lo mandamos al login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Si el usuario tiene sesión pero su rol no coincide con el permitido, denegamos el acceso (RF-29 y RF-30)
        if (Auth::user()->role !== $role) {
            abort(403, 'Acceso denegado. No tienes permisos para ingresar a esta sección.');
        }

        return $next($request);
    }
}