<?php

namespace App\Http\Controllers;

use App\Enums\StatusPagamento;
use App\Http\Requests\StoreInscricaoRequest;
use App\Models\ClasseAluno;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Inscricao;
use App\Models\Pai;
use App\Services\ImagemService;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Http\Request;

class PaiInscricaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Pai $pai, Igreja $igreja)
    {
        $hoje = Carbon::today();

        $eventos = Evento::where('igreja_id', $igreja->id)
            ->whereDate('dt_inicio_inscricoes', '<=', $hoje)
            ->whereDate('dt_limite_inscricoes', '>=', $hoje)
            ->orderBy('dt_limite_inscricoes', 'asc')
            ->get();

        //view
        return view('perfil.pai.crianca.inscricao.index', [
            'pai' => $pai, 
            'eventos' => $eventos, 
            'igreja' => $igreja]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Pai $pai, Igreja $igreja, Evento $evento)
    {
        //view
        return view('perfil.pai.crianca.inscricao.create', ['pai' => $pai, 'igreja' => $igreja, 'evento' => $evento]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInscricaoRequest $request, Pai $pai, Igreja $igreja, Evento $evento)
    {
        $inscricao = new Inscricao();
        $inscricao->pai()->associate($pai);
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

        //salvar
        $inscricao->save();

        return redirect()->back()->with('success', "Sr. ".$pai->nome.", a Inscrição de seu(a) filho(a) ".$inscricao->crianca->nome.", feita com sucesso!!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Pai $pai, Igreja $igreja, Evento $evento)
    {
        //
        $inscricoes = Inscricao::where('pai_id', $pai->id)
            ->where('evento_id', $evento->id)
            ->get();
        
        return view('perfil.pai.crianca.inscricao.show', ['pai' => $pai, 'igreja' => $igreja, 'evento' => $evento, 'inscricoes' => $inscricoes]);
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

    //view anexar comprovante de pagamento
    public function formAnexarComprovantePagamento(Pai $pai, Igreja $igreja, Evento $evento, Inscricao $inscricao) {
        return view ('perfil.pai.crianca.inscricao.anexar', ['pai' => $pai, 'igreja' => $igreja, 'evento' => $evento, 'inscricao' => $inscricao]);
    }

    //anexar comprovante de pagamento
    public function anexarComprovantePagamento(Request $request, Pai $pai, Igreja $igreja, Evento $evento, Inscricao $inscricao) {
        //validação
        $validated = $request->validate([
            'comprovante' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:5120',
                'dimensions:min_width=100,min_height=100'
            ]
        ]);

        //salvar o comprovante
        if($request->hasFile('comprovante')) {
            $inscricao->comprovante = ImagemService::saveAsWebp(
                $request->file('comprovante'),
                'comprovantes'
            );
            
            $inscricao->update();
        }

        return redirect()->back()->with('success', 'Comprovante de pagamento enviado para análise.');
    }

    //pai cancelar inscrição do filho
    public function cancelar (Pai $pai, Igreja $igreja, Evento $evento, Inscricao $inscricao) {
        
        $inscricao->status_pagamento = StatusPagamento::CANCELADO;
        $inscricao->update();

        return redirect()->back()->with('success', 'Inscrição cancelada com sucesso!!');
    }
}
