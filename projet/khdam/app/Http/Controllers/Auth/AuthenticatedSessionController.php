<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    //fonction pour afficher la vue de cnx
    public function create(): View
    {
        return view('auth.login');
    }

    //fonction pour la soumission du formulaire de cnx du user
    public function store(LoginRequest $request): RedirectResponse
    {
        //verif des info then generation du session
        $request->authenticate();
        $request->session()->regenerate();
        //verif du type du user
        $user = Auth::user();
                if ($user->type === 'medecin') {
            return redirect()->route('medecin.page'); 
        }
        if ($user->type === 'patient') {
            return redirect()->route('patient.dashboard'); 
        }
        if ($user->type === 'admin') {
            return redirect()->route('secretaire.index'); 
        }
    }

    //fct pour la deconnexion du user
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
