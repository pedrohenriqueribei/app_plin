<?php

namespace App\Http\Controllers;

use App\Enums\StatusPagamento;
use App\Enums\StatusParcelaInscricao;
use App\Http\Requests\InscricaoRequest;
use App\Models\Coordenador;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Inscricao;
use App\Models\ParcelaInscricao;
use App\Services\ImagemService;
use App\Services\InscricaoService;
use App\Services\ParcelamentoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use function Symfony\Component\Clock\now;

class InscricaoController extends Controller
{
    public function index(Coordenador $coordenador)
    {
        $inscricoes = Inscricao::with(['evento', 'crianca', 'igreja', 'mae', 'pai'])->latest()->paginate(10);
        return view('perfil.coordenador.igreja.inscricao.index', compact('coordenador','inscricoes'));
    }

    public function create()
    {
        return view('perfil.coordenador.igreja.inscricao.create');
    }

    public function store(InscricaoRequest $request, InscricaoService $service, ParcelamentoService $parcelamentoService, Coordenador $coordenador, Evento $evento, Igreja $igreja)
    {
        
    }

    public function show(Coordenador $coordenador, Evento $evento, Igreja $igreja, Inscricao $inscricao)
    {
        return view('perfil.coordenador.igreja.inscricao.show', compact('coordenador', 'evento','inscricao', 'igreja'));
    }

    public function edit(Coordenador $coordenador, Inscricao $inscricao)
    {
        return view('perfil.coordenador.igreja.inscricao.edit', compact('coordenador','inscricao'));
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

    //confirmar pagamento da parcela
    public function confirmarPagamento (Coordenador $coordenador, Igreja $igreja, Inscricao $inscricao, ParcelaInscricao $parcela_inscricao) {
        $parcela_inscricao->status = StatusParcelaInscricao::PAGO;
        $parcela_inscricao->confirmado_por = $coordenador->id;
        $parcela_inscricao->dt_pagamento = now();

        $parcela_inscricao->update();

        //verifica se todas as parcelas estão pagas
        if ($inscricao->isQuitado()) {
            $inscricao->update([
                'status_pagamento' => StatusPagamento::CONCLUIDO
            ]);
        }

        return redirect()->back()->with('success', "Pagamento da parcela nº $parcela_inscricao->numero_parcela confirmado para inscrição de ". $inscricao->crianca->nome);
    }

    //cancelar inscrição
    public function cancelarInscricao (Coordenador $coordenador, Igreja $igreja, Inscricao $inscricao) {
        
        $inscricao->update([
            'status_pagamento' => StatusPagamento::CANCELADO
        ]);

        $inscricao->parcelas()->update([
            'status' => StatusParcelaInscricao::CANCELADO
        ]);

        return redirect()->back()->with(
            'success',
            'Inscrição de ' . $inscricao->crianca->nome . ' foi atualizada para cancelada.'
        );
    }

    //isentar inscrição da taxa de pagamento
    public function isentarInscricao(Coordenador $coordenador, Igreja $igreja, Inscricao $inscricao)
    {
        $inscricao->update([
            'status_pagamento' => StatusPagamento::ISENTO
        ]);

        $inscricao->parcelas()->update([
            'status' => StatusParcelaInscricao::ISENTO
        ]);

        return redirect()->back()->with(
            'success',
            'Inscrição de ' . $inscricao->crianca->nome . ' foi atualizada para isento.'
        );
    }

    //retornar inscrição para pendente
    public function retornarPendente(Coordenador $coordenador, Igreja $igreja, Inscricao $inscricao)
    {
        $inscricao->update([
            'status_pagamento' => StatusPagamento::PENDENTE
        ]);

        $inscricao->parcelas()->update([
            'status' => StatusParcelaInscricao::PENDENTE
        ]);

        return redirect()->back()->with(
            'success',
            'Inscrição de ' . $inscricao->crianca->nome . ' foi atualizada para pendente.'
        );
    }
}
