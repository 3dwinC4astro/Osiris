<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Si el usuario está inactivo, cerrar sesión y redirigir con error
            if ($user->estado === 0) {
                Auth::logout();
                return redirect('/')->with('error', 'Tu cuenta está inactiva. Contacta al administrador.');
            }

            // Si el usuario tiene los roles permitidos, continuar
            if ($user->hasAnyRole(['administrador', 'mercadeo'])) {
                return $next($request);
            }
        }

        // Redirección por acceso no autorizado
        return redirect('/aspirantes')->with('error', 'No tienes permiso para acceder a esta página.');
    }
}
