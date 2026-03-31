<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Sexo;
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

            // Verifica se está ativo (usando o método do model)
            if (!$professor->perfil_ativo) {
                Auth::guard('professor')->logout(); // Desloga
                return back()->withErrors([
                    'email' => 'Este professor está inativo e não pode acessar o sistema.',
                ]);
            }

            return $this->redirectAposLoginProfessor($professor);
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

    /**
     * Define para onde redirecionar, evitando loops em rotas de login.
     */
    private function redirectAposLoginprofessor($professor)
    {
        $urlPretendida = session()->get('url.intended');

        if ($urlPretendida && str_contains($urlPretendida, route('home'))) {
            session()->forget('url.intended');
        }


        if($professor->sexo === Sexo::MASCULINO) {
            // O redirecionamento acontece aqui dentro agora
            return redirect()->intended(route('perfil.professor.show', ['professor' => $professor->id]))
                            ->with('success', 'Usuário logado com sucesso!');
        } else {
            // O redirecionamento acontece aqui dentro agora
            return redirect()->intended(route('perfil.professor.show', ['professor' => $professor->id]))
                            ->with('success', 'Usuária logada com sucesso!');
        }
    }
}
