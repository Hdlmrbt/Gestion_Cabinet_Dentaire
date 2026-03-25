<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckDoctor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Vérifie si l'utilisateur est connecté et a le rôle de médecin
        if (Auth::check() && Auth::user()->type === 'medecin') {
            return $next($request);
        }

        // Redirection si l'utilisateur n'est pas médecin
        return redirect('/')->withErrors('Accès réservé aux médecins.');
    }
}