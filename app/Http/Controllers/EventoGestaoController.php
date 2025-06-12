<?php

namespace App\Http\Controllers;

use App\Enums\StatusPagamento;
use App\Models\Coordenador;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Inscricao;
use Illuminate\Http\Request;

class EventoGestaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Coordenador $coordenador, Igreja $igreja, Evento $evento)
    {
        $dadosGrafico = [
            'pago' => Inscricao::where('evento_id', $evento->id)->where('status_pagamento', StatusPagamento::PAGO)->count(),
            'pendente' => Inscricao::where('evento_id', $evento->id)->where('status_pagamento', StatusPagamento::PENDENTE)->count(),
            'cancelado' => Inscricao::where('evento_id', $evento->id)->where('status_pagamento', StatusPagamento::CANCELADO)->count(),
            'isento' => Inscricao::where('evento_id', $evento->id)->where('status_pagamento', StatusPagamento::ISENTO)->count(),
        ];

        

        //painel principal
        return view('perfil.coordenador.gestao.eventos.index', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'evento' => $evento,
            'dadosGrafico' => $dadosGrafico,
            
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
