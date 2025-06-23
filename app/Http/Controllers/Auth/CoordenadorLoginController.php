<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CoordenadorLoginController extends Controller
{
    //formulário de login 
    public function login() : View{
        return view ('auth.coordenador-login');
    }

    //autenticar o login
    public function autenticar (Request $request) {
        
        //validação
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credenciais = $request->only('email', 'password');

        if(Auth::guard('coordenador')->attempt($credenciais)){
            $request->session()->regenerate();
            $coordenador = Auth::guard('coordenador')->user();

            // Verifica se está ativo (usando o método do model)
            if (!$coordenador->perfil_ativo) {
                Auth::guard('professor')->logout(); // Desloga
                return back()->withErrors([
                    'email' => 'Este professor está inativo e não pode acessar o sistema.',
                ]);
            }

            return redirect()->intended(route('perfil.coordenador.show', ['coordenador' => $coordenador]))->with('success', 'Usuário logado com sucesso!');
        }

        return back()->withErrors([
            'password' => 'Email ou Senha incorretos'
        ])->withInput();
    }

    //fazer logout
    public function logout(Request $request) {
        Auth::guard('coordenador')->logout();

        $request->session()->invalidate();

        $request->session()->regenerate();

        return redirect()->route('home');
    }
}
