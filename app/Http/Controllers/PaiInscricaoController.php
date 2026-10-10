<?php

namespace App\Http\Controllers;

use App\Enums\StatusPagamento;
use App\Http\Requests\StoreInscricaoRequest;
use App\Models\ClasseAluno;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Inscricao;
use App\Models\Pai;
use App\Models\ParcelaInscricao;
use App\Services\ImagemService;
use App\Services\InscricaoService;
use App\Services\ParcelamentoService;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Support\Facades\Auth;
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
        $pai = Auth::guard('pai')->user();

        //view
        return view('perfil.pai.crianca.inscricao.create', ['pai' => $pai, 'igreja' => $igreja, 'evento' => $evento]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInscricaoRequest $request, InscricaoService $service, ParcelamentoService $parcelamentoService, Pai $pai, Igreja $igreja, Evento $evento)
    {
        $inscricao = $service->salvar(
            data: $request->validated(),
            maeId: null,
            paiId: $pai->id,
            evento: $evento,
            igreja: $igreja,
        );

        $parcelamentoService->gerar(
            inscricaoId: $inscricao->id,
            valorTotal: $evento->taxa_inscricao,
            quantidadeParcelas: $request->parcelamento,
            primeiroVencimento: now()
        );

        return redirect()->back()->with('success', "Sr. ".$pai->nome.", a Inscrição de seu(a) filho(a) ".$inscricao->crianca->nome.", feita com sucesso!!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Pai $pai, Igreja $igreja, Evento $evento, Inscricao $inscricao)
    {     
        return view('perfil.pai.crianca.inscricao.show', ['pai' => $pai, 'igreja' => $igreja, 'evento' => $evento, 'inscricao' => $inscricao]);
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
    public function formAnexarComprovantePagamento(Pai $pai, Igreja $igreja, Evento $evento, 
        Inscricao $inscricao, ParcelaInscricao $parcela_inscricao) {
        
        return view ('perfil.pai.crianca.inscricao.anexar', [
            'pai' => $pai, 
            'igreja' => $igreja, 
            'evento' => $evento, 
            'inscricao' => $inscricao,
            'parcela_inscricao' => $parcela_inscricao
            ]);
    }

    //anexar comprovante de pagamento
    public function anexarComprovanteStore(Request $request, Pai $pai, Igreja $igreja, Evento $evento, 
        Inscricao $inscricao, ParcelaInscricao $parcela_inscricao) {
        
        // ✅ Validação
        $request->validate([
            'forma_pagamento' => 'required|in:PIX,Cartão,Boleto,Dinheiro',
            'comprovante'     => 'required|file|mimes:jpg,jpeg,png,pdf,webp|max:2048',
        ]);

        //salvar comprovante
        ParcelamentoService::salvarComprovante($parcela_inscricao, $request->forma_pagamento, $request->file('comprovante'));

        return redirect()->back()->with('success', 'Comprovante de pagamento enviado para análise.');
    }

    //pai cancelar inscrição do filho
    public function cancelar (Pai $pai, Igreja $igreja, Evento $evento, Inscricao $inscricao) {
        
        $inscricao->status_pagamento = StatusPagamento::CANCELADO;
        $inscricao->update();

        return redirect()->back()->with('success', 'Inscrição cancelada com sucesso!!');
    }
}
