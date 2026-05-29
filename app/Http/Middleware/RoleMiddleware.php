<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    // Filtra la petición dependiendo del rol del usuario
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Si el rol del usuario actual está dentro de los permitidos, adelante
        if (in_array($user->role, $roles, true)) {
            return $next($request);
        }

        // Si no tiene permiso, no le dejamos entrar
        abort(403, 'No tienes permisos para acceder a esta sección.');
    }
}
