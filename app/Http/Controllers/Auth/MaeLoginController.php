<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaeLoginController extends Controller
{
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

        if(Auth::guard('mae')->attempt($credenciais)) {
            $request->session()->regenerate();
            $mae = Auth::guard('mae')->user(); // Obtém a mãe autenticada
            

            return redirect()->route('perfil.mae.index', ['mae' => $mae->id ]);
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
}
