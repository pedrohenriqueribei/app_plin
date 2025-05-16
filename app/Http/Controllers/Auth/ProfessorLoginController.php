<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfessorLoginController extends Controller
{
    //formulário de login
    public function login() : View {
        return view('auth.professor-login');
    }

    //autenticar login
    public function autenticar(Request $request){
        //validação
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credencials = $request->only('email', 'password');

        if(Auth::guard('professor')->attempt($credencials)){
            $request->session()->regenerate();
            $professor = Auth::guard('professor')->user();

            return redirect()->intended(route('perfil.professor.show', ['professor' => $professor]))->with('success', 'Usuário logado com sucesso.');
        }

        return back()->withErrors([
            'password' => 'Email ou senha incorretos'
        ]);
    }

    //fazer logout
    public function logout(Request $request){
        Auth::guard('professor')->logout();

        $request->session()->invalidate();

        $request->session()->regenerate();

        return redirect()->route('home');
    }
}
