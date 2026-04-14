<?php

namespace App\Http\Controllers;

use App\Enums\StatusPagamento;
use App\Http\Requests\InscricaoRequest;
use App\Models\Coordenador;
use App\Models\Igreja;
use App\Models\Inscricao;
use App\Services\ImagemService;
use App\Services\InscricaoService;
use App\Services\ParcelamentoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InscricaoController extends Controller
{
    public function index()
    {
        $inscricoes = Inscricao::with(['evento', 'crianca', 'igreja', 'mae', 'pai'])->latest()->paginate(10);
        return view('perfil.coordenador.igreja.inscricao.index', compact('inscricoes'));
    }

    public function create()
    {
        return view('perfil.coordenador.igreja.inscricao.create');
    }

    public function store(InscricaoRequest $request, InscricaoService $service, ParcelamentoService $parcelamentoService)
    {
        
        $inscricao = $service->salvar($request->validated());

        $parcelamentoService->gerar(
            inscricaoId: $inscricao->id,
            valorTotal: $request->valor_total,
            quantidadeParcelas: $request->parcelamento,
            primeiroVencimento: now()
        );

        return redirect()->route('perfil.coordenador.igreja.inscricao.index')->with('success', 'Inscrição criada com sucesso.');
    }

    public function show(Inscricao $inscricao)
    {
        return view('perfil.coordenador.igreja.inscricao.show', compact('inscricao'));
    }

    public function edit(Inscricao $inscricao)
    {
        return view('perfil.coordenador.igreja.inscricao.edit', compact('inscricao'));
    }

    public function update(InscricaoRequest $request, Inscricao $inscricao)
    {
        $data = $request->validated();

        if ($request->hasFile('comprovante')) {
            // Apaga o antigo se existir
            ImagemService::delete($inscricao->comprovante);

            $dada['comprovante'] = ImagemService::saveAsWebp(
                $request->file('comprovante'),
                'comprovantes'
            );
        }

        $inscricao->update($data);

        return redirect()->route('perfil.coordenador.igreja.inscricao.index')->with('success', 'Inscrição atualizada com sucesso.');
    }

    public function destroy(Inscricao $inscricao)
    {
        if ($inscricao->comprovante) {
            Storage::disk('public')->delete($inscricao->comprovante);
        }

        $inscricao->delete();

        return redirect()->route('perfil.coordenador.igreja.inscricao.index')->with('success', 'Inscrição removida.');
    }

    
    //ver comprovante de pagamento
    public function comprovante (Coordenador $coordenador, Igreja $igreja, Inscricao $inscricao) {
        //view
        return view ('perfil.coordenador.igreja.inscricao.comprovante', ['coordenador' => $coordenador, 'igreja' => $igreja, 'inscricao' => $inscricao]);
    }

    //confirmar pagamento
    public function confirmarPagamento (Coordenador $coordenador, Igreja $igreja, Inscricao $inscricao) {
        $inscricao->status_pagamento = StatusPagamento::PAGO;

        $inscricao->update();

        return redirect()->back()->with('success', 'Pagamento confirmado para inscrição de '. $inscricao->crianca->nome);
    }

    //cancelar inscrição
    public function cancelarInscricao (Coordenador $coordenador, Igreja $igreja, Inscricao $inscricao) {
        $inscricao->status_pagamento = StatusPagamento::CANCELADO;

        $inscricao->update();

        return redirect()->back()->with('success', 'Inscrição de '. $inscricao->crianca->nome .' cancelado com sucesso!!');
    }

    //insentar inscrição da taxa de pagamento
    public function insentarInscricao (Coordenador $coordenador, Igreja $igreja, Inscricao $inscricao) {
        $inscricao->status_pagamento = StatusPagamento::ISENTO;

        $inscricao->update();

        return redirect()->back()->with('success', 'Inscrição de '. $inscricao->crianca->nome.' foi atualizado para insento.');
    }
}
