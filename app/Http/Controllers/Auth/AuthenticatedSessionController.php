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
     * Display the login view.
     */
    public function create() 
    {
        //return view('auth.login');
/**
        if(auth()->guard('mae')->user()){
            return view('perfil.mae.login');
        } elseif (auth()->guard('pai')->user()){
            return view('perfil.pai.');
        } elseif (auth()->guard('coordenador')->user()) {
            return view('perfil.coordenador.login');
        } elseif (auth()->guard('professor')->user()) {
            return view('perfil.professor.login');
        }
        return redirect()->route('home');
*/
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/home');
    }
}
