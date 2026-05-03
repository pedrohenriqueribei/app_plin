<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PaiController;
use App\Http\Requests\PaiStoreRequest;
use App\Services\PaiService;
use App\Traits\Traits\RedirectsUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaiLoginController extends Controller
{
    use RedirectsUsers;

    //pai fazer cadastro
    public function registroDePai() : View {
        return view('perfil.pai.registrar');
    }

    //registrar de fato
    public function store(PaiStoreRequest $request, PaiService $service)
    {
        $pai = $service->criar($request->validated());

        return redirect()->route('boas_vindas', ['user' => $pai, 'route' => 'pai']);
    }

    //exibi o form de login de pai
    public function showLoginForm() {
        return view('auth.pai-login');
    }

    //autenticar o login
    public function login (Request $request) {
        
        //validação
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credenciais = $request->only('email', 'password');

        if (Auth::guard('pai')->attempt($credenciais)) {
            $request->session()->regenerate();
            $pai = Auth::guard('pai')->user(); 
            
            return $this->redirectAfterLogin($pai, 'perfil.pai.show', 'pai');
        }

        return back()->withErrors([
            'password' => 'Email ou Senha incorretos'
        ])->withInput();
    }

    //fazer logout
    public function logout(Request $request) {
        Auth::guard('pai')->logout();

        $request->session()->invalidate();

        $request->session()->regenerate();

        return redirect()->route('home');
    }
}
