<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSuperAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si no hay usuario o su perfil no es SUPERADMIN, redirigimos
        if (! $request->user() || $request->user()->perfil !== 'SUPERADMIN') {
            return redirect('/')->with('error', 'No tenés permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}

