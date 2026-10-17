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
            'concluido' => Inscricao::where('evento_id', $evento->id)->where('status_pagamento', StatusPagamento::CONCLUIDO)->count(),
            'pendente' => Inscricao::where('evento_id', $evento->id)->where('status_pagamento', StatusPagamento::PENDENTE)->count(),
            'cancelado' => Inscricao::where('evento_id', $evento->id)->where('status_pagamento', StatusPagamento::CANCELADO)->count(),
            'isento' => Inscricao::where('evento_id', $evento->id)->where('status_pagamento', StatusPagamento::ISENTO)->count(),
            'gratuito' => Inscricao::where('evento_id', $evento->id)->where('status_pagamento', StatusPagamento::GRATUITO)->count(),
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
     * Confirmar inscrição de um participante no evento.
     */
    public function confirmarInscricaoPendente(Coordenador $coordenador, Igreja $igreja, Evento $evento, Inscricao $inscricao)
    {
        //dd($evento, $inscricao);

        // Verifica se a inscrição pertence ao evento
        if ($inscricao->evento_id !== $evento->id) {
            abort(404, 'Inscrição não encontrada para este evento.');
        }

        // Verifica se o status do pagamento é PENDENTE
        if ($inscricao->status_pagamento !== StatusPagamento::PENDENTE) {
            abort(400, 'A inscrição não está pendente e não pode ser confirmada.');
        }

        // Atualiza o status do pagamento para CONCLUIDO
        $inscricao->status_pagamento = StatusPagamento::CONCLUIDO;
        $inscricao->save();

        return redirect()->route('perfil.coordenador.igreja.inscricao.show', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'evento' => $evento,
            'inscricao' => $inscricao,
        ])->with('success', 'Inscrição confirmada com sucesso.');
    }

    /**
     * Rejeitar inscrição de um participante no evento.
     */
    public function rejeitarInscricaoPendente(Coordenador $coordenador, Igreja $igreja, Evento $evento, Inscricao $inscricao)
    {   
        // Verifica se a inscrição pertence ao evento
        if ($inscricao->evento_id !== $evento->id) {
            abort(404, 'Inscrição não encontrada para este evento.');
        }

        // Verifica se o status do pagamento é PENDENTE
        if ($inscricao->status_pagamento !== StatusPagamento::PENDENTE) {
            abort(400, 'A inscrição não está pendente e não pode ser rejeitada.');
        }

        // Atualiza o status do pagamento para CANCELADO
        $inscricao->status_pagamento = StatusPagamento::CANCELADO;
        $inscricao->save();

        return redirect()->route('perfil.coordenador.igreja.inscricao.show', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'evento' => $evento,
            'inscricao' => $inscricao,
        ])->with('success', 'Inscrição rejeitada com sucesso.');
    }

    

}
