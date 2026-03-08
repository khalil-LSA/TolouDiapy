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
    /**
     * Affiche la vue de connexion.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Gère une requête d'authentification entrante.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // CORRECTION : On redirige vers 'admin.dashboard' au lieu de 'dashboard'
        // C'est ici que se faisait le "Not Found" après la connexion
        return redirect()->intended(route('admin.dashboard', absolute: false));
    }

    /**
     * Détruit une session authentifiée (Déconnexion).
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Redirige vers la vitrine après déconnexion
        return redirect('/');
    }
}
