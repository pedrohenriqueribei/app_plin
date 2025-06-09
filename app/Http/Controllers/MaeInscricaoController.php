<?php

namespace App\Http\Controllers;

use App\Enums\StatusPagamento;
use App\Http\Requests\StoreInscricaoRequest;
use App\Models\Crianca;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Inscricao;
use App\Models\Mae;
use Carbon\Carbon;
use Illuminate\Http\Request;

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
    public function create(Mae $mae, Igreja $igreja, Evento $evento)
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

        // Verifica se um comprovante foi enviado
        if ($request->hasFile('comprovante')) {
            $caminho = $request->file('comprovante')->store('comprovantes', 'public');
            $inscricao->comprovante = $caminho;
        }

        $inscricao->save();

        return redirect()->back()->with('success', 'Incrição feita com sucesso!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
}
