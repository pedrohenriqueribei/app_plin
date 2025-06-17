<?php

namespace App\Http\Controllers;

use App\Enums\StatusPagamento;
use App\Http\Requests\CheckInRequest;
use App\Models\CheckIn;
use App\Models\ClasseAluno;
use App\Models\Crianca;
use App\Models\Culto;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Inscricao;
use App\Models\Mae;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class MaeCheckInController extends Controller
{
    //encaminhar para página de check-in do filho
    public function index (Igreja $igreja)  {
        $mae = auth()->guard('mae')->user();
        $now = Carbon::now();

        // Pegar o dia da semana em lowercase (ex: 'domingo', 'segunda' etc.)
        $diaSemana = strtolower(now()->locale('pt_BR')->dayName);

        // Hora atual
        $horaAtual = Carbon::now()->format('H:i:s');
        $dataAtual = $now->format('Y-m-d');

        // Buscar culto correspondente
        $culto = Culto::where('igreja_id', $igreja->id)
            ->where('dia_da_semana', $diaSemana)
            ->where('hr_inicio', '<=', $horaAtual)
            ->where('hr_fim', '>=', $horaAtual)
            ->first();
        
        $evento = null;

        if ($culto === null) {
            // Nenhum culto encontrado para o dia/hora atual, busca evento pela data e hora
            $evento = Evento::where('dt_inicio', '<=', $dataAtual)
                ->where('dt_fim', '>=', $dataAtual)
                ->where('hr_inicio', '<=', $horaAtual)
                ->where('hr_fim', '>=', $horaAtual)
                ->first();
        }

        return view('perfil.mae.crianca.index', ['mae' => $mae, 'culto' => $culto, 'evento' => $evento, 'igreja' => $igreja]);
    }

    //registrar check-in do filho
    public function checkin (CheckInRequest $request, Mae $mae){

        $checkIn = new CheckIn($request->validated());

        // Buscar a criança
        $crianca = Crianca::findOrFail($checkIn['crianca_id']);

        // Verificar se há evento e se requer inscrição paga
        if ($request->filled('evento_id')) {
            $evento = Evento::findOrFail($request->input('evento_id'));

            if ($evento->checkin_somente_inscritos) {
                $inscricao = Inscricao::where('evento_id', $evento->id)
                    ->where('crianca_id', $crianca->id)
                    ->whereIn('status_pagamento', [StatusPagamento::PAGO, StatusPagamento::ISENTO])
                    ->first();

                if (!$inscricao) {
                    return redirect()->back()->with('error', "Para este evento, o check-in só é permitido para crianças com inscrição confirmada.");
                }

                // associa o evento ao check-in (se necessário)
                $checkIn->evento()->associate($evento);
            }
        }

        // Encontrar a classe compatível com a idade
        $classe = ClasseAluno::where('idade_min', '<=', $crianca->idade)
            ->where('idade_max', '>=', $crianca->idade)
            ->where('igreja_id', $request->input('igreja_id'))
            ->first();
        
        if (!$classe) {
            return redirect()->back()->with('error', "Não há classe definida para a idade da criança.");
        }


        //associar mãe
        $checkIn->mae()->associate($mae);

        //associar criança
        $checkIn->crianca()->associate($crianca);

        //associar classe
        $checkIn->classe()->associate($classe);

        //associar igreja
        $checkIn->igreja()->associate($checkIn->igreja);

        $checkIn->save();

        // redirecionar ou retornar resposta
        return redirect()->back()->with('success', "Querida mãe $mae->nome, Check-in de $crianca->nome na Turma $classe->nome realizado com sucesso!");
    }
}
