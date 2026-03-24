<?php

namespace App\Http\Controllers;

use App\Http\Requests\CriancaStoreRequest;
use App\Http\Requests\CriancaUpdateRequest;
use App\Http\Requests\CriancaVincularPaisRequest;
use App\Http\Requests\PaiUpdateRequest;
use App\Models\Crianca;
use App\Models\Pai;
use App\Services\CriancaService;
use App\Services\PaiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class PerfilPaiController extends Controller
{

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $pai = $request->route('pai');
            $crianca = $request->route('crianca');

            // Valida a mãe
            if ($pai && Auth::guard('pai')->id() !== $pai->id) {
                abort(403, 'Acesso não autorizado.');
            }

            // Valida a criança (se existir na rota)
            if ($crianca && $crianca->pai_id !== Auth::guard('pai')->id()) {
                abort(403, 'Criança não pertence a este pai.');
            }

            return $next($request);
        });
    }

    //após logar
    public function show(Pai $pai){
        $pai->load(['filhos', 'checkIns' => function($query){
            $query->latest()->limit(10);
        }]);

        return view('perfil.pai.show', ['pai' => $pai]);
    }

    //formulário para atualizar pai
    public function edit(Pai $pai) {
        return view('perfil.pai.edit', ['pai' => $pai]);
    }

    //atualizar
    public function update(PaiUpdateRequest $request, Pai $pai, PaiService $service) {

        $service->atualizar($pai, $request->validated());

        return redirect()->route('perfil.pai.show',['pai' => $pai])->with('success', 'Dados atualizados com sucesso!!');
    }

    //deletar conta
    public function destroy(Pai $pai) {
        //verifica se há foto associada e remove do storage
        if ($pai->foto && Storage::disk('public')->exists($pai->foto)) {
            Storage::disk('public')->delete($pai->foto);
        }

        //excluir
        $pai->delete();

        //redireciona
        return redirect()->route('home')->with('success', 'Conta de Pai removido com sucesso!!');
    }

    //form atualizar senha
    public function formPassword(Pai $pai) {
        return view ('perfil.pai.password', ['pai' => $pai]);
    }

    //atualizar nova senha
    public function updatePassword (Request $request, Pai $pai) {
        // Validação
        $validated = $request->validate([
            'password'     => 'required|string|min:8|confirmed'
        ]);

        //criptografar a senha
        $pai->password = $validated['password'];

        $pai->update();

        Auth::guard('pai')->logout(); // Desloga

        return redirect()->route('perfil.pai.login')->with('success', 'Senha alterada sucesso!!');
    }

}
