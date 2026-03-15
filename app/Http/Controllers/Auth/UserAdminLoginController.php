<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserAdminRequest;
use App\Models\UserAdmin;
use App\Services\ImagemService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserAdminLoginController extends Controller
{
    //direciona para o formulário de criação de conta de admin
    public function registrarUserAdmin() : View {
        return view('admin.registrar');
    }

    //salva o novo cadastro de admin
    public function store(UserAdminRequest $request) {

        // Os dados do formulário já foram validados com sucesso
        $userAdmin = new UserAdmin($request->validated());

        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_user_admin'
            );
        }

        $userAdmin->save();

        return redirect()->route('admin.login')->with('success', 'Usuário ADMIN registrado com sucesso!!!');
    }

    //direciona para o formulário de login
    public function showLoginForm(UserAdmin $user){
        return view('admin.login');
    }

    //faz login do usuário  admin
    public function autenticar(Request $request) {
        
        //validação
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credenciais = $request->only('email', 'password');

        if(Auth::guard('user_admin')->attempt($credenciais)){
            $request->session()->regenerate();
            $user_admin = Auth::guard('user_admin')->user();

            return redirect()->intended(route('admin.show', ['user_admin' => $user_admin]))->with('success', 'Usuário logado com sucesso!');
        }

        return back()->withErrors([
            'password' => 'Email ou Senha incorretos'
        ])->withInput();
    }

    //faz logout do usuário admin
    public function logout(Request $request) {
        Auth::guard('user_admin')->logout();

        $request->session()->invalidate();

        $request->session()->regenerate();

        return redirect()->route('home');
    }

}
