<?php

namespace App\Http\Controllers;

use App\Http\Requests\CriancaStoreRequest;
use App\Http\Requests\CriancaUpdateRequest;
use App\Http\Requests\CriancaVincularPaisRequest;
use App\Models\Crianca;
use App\Models\Pai;
use App\Services\CriancaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use Illuminate\View\View;


class PerfilPaiProleController extends Controller
{
    //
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

    //envia para o formulário para a pai cadastrar seu filho(a)
    public function create(Pai $pai) : View {
        return view('perfil.pai.crianca.create', ['pai'=>$pai]);
    }

    //salvar o cadastro de filho a partir da rota do pai
    public function store(CriancaStoreRequest $request, CriancaService $service, Pai $pai){
        
        //salvar a criança
        $crianca = $service->criar($request->validated());

        //fazer a vinculação com pai
        $crianca->pai_id = $pai->id;
        $crianca->save();

        return redirect()->route('perfil.pai.show', ['pai' => $pai])->with('success', $crianca->sexo?->value === 'M' ? "Prezado pai $pai->nome, o seu filho $crianca->nome foi cadastrado com sucesso!" : "Prezado pai $pai->nome, a sua filha $crianca->nome foi cadastrada com sucesso!");
    }

    //vincular filhos
    public function vincular (CriancaVincularPaisRequest $request, Pai $pai)
    {
        $nome = $request->validated()['nome'];

        $crianca = Crianca::where('nome', $nome)->first();

        if (!$crianca) {
            return redirect()
                ->route('perfil.pai.show', ['pai' => $pai])
                ->with('adv', 'Não foi encontrada nenhuma criança cadastrada com este nome.');
        }
        elseif ($crianca->pai_id) {
            return redirect()
                ->route('perfil.pai.show', ['pai' => $pai])
                ->with('error', 'A criança informada já possui mãe cadastrada.');
        }
        else {
            $crianca->pai_id = $pai->id;
            $crianca->save();

            return redirect()
                ->route('perfil.pai.show', ['pai' => $pai])
                ->with(
                    'info',
                    $crianca->sexo?->value === 'M'
                        ? "O seu filho {$crianca->nome} foi vinculado com sucesso!!"
                        : "A sua filha {$crianca->nome} foi vinculada com sucesso!!!"
                );
        }
    }

    //exibir dados da criança
    public function show(Pai $pai, Crianca $crianca) : View {
        //carregar check-ins da criaça
        $crianca->load(['checkIns.culto', 'checkIns.evento', 'checkIns.pai', 'checkIns.pai']);
        return view('perfil.pai.crianca.show', ['pai' => $pai,'crianca' => $crianca]);
    }

    //edita dados do filho
    public function edit(Pai $pai, Crianca $crianca) {
        return view('perfil.pai.crianca.edit', ['pai' => $pai, 'crianca' => $crianca]);
    }

    //atualizar cadastro de filho a partir das rotas de mãe
    public function update(CriancaUpdateRequest $request, CriancaService $service, Pai $pai, Crianca $crianca) {
               
        //salva a criança
        $service->atualizar($crianca, $request->validated());

        //faz a vinculação e salva
        $crianca->pai_id = $pai->id;
        $crianca->save();

        return redirect()->route('perfil.pai.show', ['pai' => $pai])->with('success', 
            $crianca->sexo?->value === 'M' ? "Prezado pai $pai->nome, o seu filho $crianca->nome foi atualizado com sucesso!" : 
            "Prezado pai $pai->nome, a sua filha $crianca->nome foi atualizada com sucesso!");

    }
}
