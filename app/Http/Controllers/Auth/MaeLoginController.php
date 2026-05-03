<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\MaeStoreRequest;
use App\Services\MaeService;
use App\Traits\Traits\RedirectsUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\RateLimiter;

class MaeLoginController extends Controller
{
    use RedirectsUsers;

    //exibi o form de login de mãe
    public function showLoginForm() {
        return view('auth.mae-login');
    }

    //fazer o login
    public function login (Request $request) {

        //validação
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credenciais = $request->only('email', 'password');

        if (Auth::guard('mae')->attempt($credenciais)) {
            $request->session()->regenerate();
            $mae = Auth::guard('mae')->user(); 
            
            return $this->redirectAfterLogin($mae, 'perfil.mae.show', 'mae');
        }

        return back()->withErrors([
            'email' => 'Email ou senha incorretos'
        ])->withInput();   
    }

    //fazer logout
    public function logout(Request $request) {
        Auth::guard('mae')->logout();
        
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/perfil/mae/login');
    }

    //mãe fazer cadastro
    public function registroDeMae() : View {
        return view('perfil.mae.registrar');
    }

    //registrar
    public function store(MaeStoreRequest $request, MaeService $maeService){

        $mae = $maeService->store($request);
        
        return redirect()->route('boas_vindas', ['user' => $mae, 'route' => 'mae']);
    }

}
