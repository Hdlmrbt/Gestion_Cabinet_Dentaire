<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMedecin
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->type !== 'medecin') {
            // Si l'utilisateur n'est pas de type 'medecin', redirigez-le ailleurs
            return redirect('/');
        }

        return $next($request);
    }
}
