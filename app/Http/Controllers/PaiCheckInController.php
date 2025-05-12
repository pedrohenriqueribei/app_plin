<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckInRequest;
use App\Models\CheckIn;
use App\Models\Culto;
use App\Models\Evento;
use App\Models\Pai;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaiCheckInController extends Controller
{
    //encaminhar para página de check-in do filho
    public function index () : View {
        $pai = auth()->guard('pai')->user();
        $now = Carbon::now();

        // Pegar o dia da semana em lowercase (ex: 'domingo', 'segunda' etc.)
        $diaSemana = strtolower(now()->locale('pt_BR')->dayName);

        // Hora atual
        $horaAtual = Carbon::now()->format('H:i:s');
        $dataAtual = $now->format('Y-m-d');

        // Buscar culto correspondente
        $culto = Culto::where('dia_da_semana', $diaSemana)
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

        return view('perfil.pai.crianca.index', ['pai' => $pai, 'culto' => $culto, 'evento' => $evento]);
    }


    //registrar check-in do filho
    public function checkin (CheckInRequest $request, Pai $pai){

        $checkIn = new CheckIn($request->validated());
        
        //associar pai
        $checkIn->pai()->associate($pai);

        $checkIn->save();

        // redirecionar ou retornar resposta
        return redirect()->back()->with('success', "Prezado $pai->nome, Check-in realizado com sucesso!");
    }
}
