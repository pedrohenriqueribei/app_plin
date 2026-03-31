<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Sexo;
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
                Auth::guard('coordenador')->logout(); // Desloga
                return back()->withErrors([
                    'email' => 'Este coordenador está inativo e não pode acessar o sistema.',
                ]);
            }

            return $this->redirectAposLoginCoordenador($coordenador);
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

    /**
     * Define para onde redirecionar, evitando loops em rotas de login.
     */
    private function redirectAposLoginCoordenador($coordenador)
    {
        
        $urlPretendida = session()->get('url.intended');

        if ($urlPretendida && str_contains($urlPretendida, route('home'))) {
            session()->forget('url.intended');
        }


        if($coordenador->sexo === Sexo::MASCULINO) {
            // O redirecionamento acontece aqui dentro agora
            return redirect()->intended(route('perfil.coordenador.show', ['coordenador' => $coordenador->id]))
                            ->with('success', 'Usuário logado com sucesso!');
        } else {
            // O redirecionamento acontece aqui dentro agora
            return redirect()->intended(route('perfil.coordenador.show', ['coordenador' => $coordenador->id]))
                            ->with('success', 'Usuária logada com sucesso!');
        }
    }
}
