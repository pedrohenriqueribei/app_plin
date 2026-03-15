<?php

namespace App\Http\Controllers;

use App\Enums\StatusPagamento;
use App\Http\Requests\StoreInscricaoRequest;
use App\Models\ClasseAluno;
use App\Models\Crianca;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Inscricao;
use App\Models\Mae;
use App\Services\ImagemService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaeInscricaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Mae $mae, Igreja $igreja)
    {
        $hoje = Carbon::today();

        $eventos = Evento::where('igreja_id', $igreja->id)
            ->whereDate('dt_inicio_inscricoes', '<=' , $hoje)
            ->whereDate('dt_limite_inscricoes', '>=' , $hoje)
            ->orderBy('dt_limite_inscricoes', 'asc')
            ->get();
            
        //view
        return view('perfil.mae.crianca.inscricao.index', [ 'mae' => $mae, 'eventos' => $eventos, 'igreja' => $igreja]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Mae $mae, Igreja $igreja, Evento $evento) : View
    {
        //view
        return view('perfil.mae.crianca.inscricao.create', ['mae' => $mae, 'igreja' => $igreja, 'evento' => $evento]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInscricaoRequest $request, Mae $mae, Igreja $igreja, Evento $evento)
    {
        $inscricao = new Inscricao();
        $inscricao->mae()->associate($mae);
        $inscricao->crianca()->associate($request->input('crianca_id'));
        $inscricao->igreja()->associate($igreja);
        $inscricao->evento()->associate($evento);
        $inscricao->status_pagamento = StatusPagamento::PENDENTE;

        // Encontrar a classe compatível com a idade
        $classe = ClasseAluno::where('idade_min', '<=', $inscricao->crianca->idade)
            ->where('idade_max', '>=', $inscricao->crianca->idade)
            ->where('igreja_id', $igreja->id)
            ->first();
        
        if (!$classe) {
            return redirect()->back()->with('error', "Não há classe definida para a idade da criança.");
        }

        //associar classe
        $inscricao->classe()->associate($classe);

        // Verifica se um comprovante foi enviado
        if ($request->hasFile('comprovante')) {
            $inscricao->comprovante = ImagemService::saveAsWebp(
                $request->file('comprovante'),
                'comprovantes'
            );
        }

        $inscricao->save();

        return redirect()->back()->with('success', 'Incrição feita com sucesso!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mae $mae, Igreja $igreja, Evento $evento)  : View
    {
        //
        $inscricoes = Inscricao::where('mae_id', $mae->id)
            ->where('evento_id', $evento->id)
            ->get();

        return view('perfil.mae.crianca.inscricao.show', ['mae' => $mae, 'igreja' => $igreja, 'evento' => $evento, 'inscricoes' => $inscricoes]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    //mãe anexar comprovante de pagamento
    public function formAnexarComprovantePagamento(Mae $mae, Igreja $igreja, Evento $evento, Inscricao $inscricao) : view {
        return view ('perfil.mae.crianca.inscricao.anexar', ['mae' => $mae, 'igreja' => $igreja, 'evento' => $evento, 'inscricao' => $inscricao]);
    }

    public function anexarComprovantePagamento(Request $request, Mae $mae, Igreja $igreja, Evento $evento, Inscricao $inscricao)  {
        //validação
         $validated = $request->validate([
            'comprovante' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif,webp,pdf',
                'max:5120',
                'dimensions:min_width=100,min_height=100'
            ],
        ]);

        // Aqui você pode salvar o comprovante, exemplo:
        if ($request->hasFile('comprovante')) {
            $inscricao->comprovante = ImagemService::saveAsWebp(
                $request->file('comprovante'),
                'comprovantes'
            );

            $inscricao->update();
        }

        return redirect()->back()->with('success', 'Comprovante enviado com sucesso! Vamos analisar as informações passadas e em breve confirmaremos a inscrição.');
    }

    //mãe cancelar inscrição de filho
    public function cancelar (Mae $mae, Igreja $igreja, Evento $evento, Inscricao $inscricao) {

        $inscricao->status_pagamento = StatusPagamento::CANCELADO;
        $inscricao->update();

        return redirect()->back()->with('success', 'Inscrição cancelada com sucesso!!');
    }
}
