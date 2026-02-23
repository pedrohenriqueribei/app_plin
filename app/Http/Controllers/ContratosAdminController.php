<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContratoRequest;
use App\Models\Contrato;
use App\Models\Coordenador;
use App\Models\Igreja;
use App\Models\ParcelaContrato;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ContratosAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //todos contratos
        $contratos = Contrato::all();
        return view('admin.contratos.index', ['contratos' => $contratos]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $igrejas = Igreja::all(); // Busca todas as igrejas do banco de dados
        $coordenadores = Coordenador::all();

        return view('admin.contratos.create', compact('igrejas', 'coordenadores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContratoRequest $request)
    {
        //validação
        $dados = $request->validated();

        
        //caso vl_parcela esteja em branco
        if($dados['vl_parcela'] == null) {
            $dados['vl_parcela'] = $dados['vl_contrato'] / $dados['quantidade_parcelas'];
        }

        
        //salva o contrato
        $contrato = Contrato::create($dados);
        //dd($contrato);
        
        //gere parcelas do contrato
        $inicio = Carbon::parse($contrato->dt_pagamento ?? $contrato->inicio_contrato);
        $quantidade = $contrato->quantidade_parcelas ?? 1;
        $valorParcela = $contrato->vl_parcela ?? 0;

        // Gera parcelas
        for ($i = 0; $i < $quantidade; $i++) {
            ParcelaContrato::create([
                'contrato_id' => $contrato->id,
                'vl_parcela' => $valorParcela,
                'dt_vencimento' => $inicio->copy()->addDays($i * 30),
                'status' => 'pendente'
            ]);
        }


        return redirect()->route('admin.contratos.index')->with('success', 'Novo contrato cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Contrato $contrato)
    {
        //view
        return view('admin.contratos.show', ['contrato' => $contrato]);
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
