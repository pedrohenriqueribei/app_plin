<?php

namespace App\Http\Controllers;

use App\Http\Requests\CriancaStoreRequest;
use App\Http\Requests\CriancaUpdateRequest;
use App\Http\Requests\CriancaVincularPaisRequest;
use App\Models\Crianca;
use App\Models\Mae;
use App\Services\CriancaService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PerfilMaeProleController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $mae = $request->route('mae');
            $crianca = $request->route('crianca');

            // Valida a mãe
            if ($mae && Auth::guard('mae')->id() !== $mae->id) {
                abort(403, 'Acesso não autorizado.');
            }

            // Valida a criança (se existir na rota)
            if ($crianca && $crianca->mae_id !== Auth::guard('mae')->id()) {
                abort(403, 'Criança não pertence a esta mãe.');
            }

            return $next($request);
        }); 
    }

    //vincular filhos
    public function vincular (CriancaVincularPaisRequest $request, Mae $mae)
    {
        $nome = $request->validated()['nome'];

        $crianca = Crianca::where('nome', $nome)->first();

        if (!$crianca) {
            return redirect()
                ->route('perfil.mae.show', ['mae' => $mae])
                ->with('adv', 'Não foi encontrada nenhuma criança cadastrada com este nome.');
        }
        elseif ($crianca->mae_id) {
            return redirect()
                ->route('perfil.mae.show', ['mae' => $mae])
                ->with('error', 'A criança informada já possui mãe cadastrada.');
        }
        else {
            $crianca->mae_id = $mae->id;
            $crianca->save();

            return redirect()
                ->route('perfil.mae.show', ['mae' => $mae])
                ->with(
                    'info',
                    $crianca->sexo?->value === 'M'
                        ? "O seu filho {$crianca->nome} foi vinculado com sucesso!!"
                        : "A sua filha {$crianca->nome} foi vinculada com sucesso!!!"
                );
        }
    }

    //envia para o formulário para a mãe cadastrar seu filho(a)
    public function create(Mae $mae) : View {
        
        return view('perfil.mae.crianca.create', ['mae' => $mae]);
    }

    //salva o cadastro do filho a a partir da rota de mãe
    public function store(CriancaStoreRequest $request, CriancaService $service, Mae $mae) 
    {
        
        //salva a criança
        $crianca = $service->criar($request->validated());

        //faz a vinculação e salva
        $crianca->mae_id = $mae->id;
        $crianca->save();

        return redirect()->route('perfil.mae.show', ['mae' => $mae->id])->with('success', $crianca->sexo?->value === 'M' ? "Querida mãe $mae->nome, o seu filho $crianca->nome foi cadastrado com sucesso!" : "Querida mãe $mae->nome, a sua filha $crianca->nome foi cadastrada com sucesso!");

    }

    //exibi a criança(filho)
    public function show(Mae $mae, Crianca $crianca) {
        //carregar o culto e evento vinculado ao check-in
        $crianca->load(['checkIns.culto', 'checkIns.evento', 'checkIns.mae', 'checkIns.pai']);
        return view('perfil.mae.crianca.show', ['mae'=> $mae, 'crianca' => $crianca]);
    }

    //direcionar para a view de edição de criança
    public function edit(Mae $mae, Crianca $crianca) : View {
        return view('perfil.mae.crianca.edit', ['mae'=> $mae, 'crianca' => $crianca]);
    }

    //atualizar cadastro de filho a partir das rotas de mãe
    public function update(CriancaUpdateRequest $request, CriancaService $service, Mae $mae, Crianca $crianca) 
    {
    
        $crianca = $service->atualizar($crianca, $request->validated());

        //faz a vinculação e salva
        $crianca->mae_id = $mae->id;
        $crianca->save();

        return redirect()->route('perfil.mae.show', ['mae' => $mae])->with('success', 
            $crianca->sexo?->value === 'M' ? "Querida mãe $mae->nome, o seu filho $crianca->nome foi atualizado com sucesso!" : 
            "Querida mãe $mae->nome, a sua filha $crianca->nome foi atualizada com sucesso!");

    }
}
