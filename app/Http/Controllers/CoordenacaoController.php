<?php

namespace App\Http\Controllers;

use App\Models\Coordenador;
use App\Models\Igreja;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CoordenacaoController extends Controller
{
    public function calendarioMensal(Request $request, Coordenador $coordenador, Igreja $igreja)
    {
        $mes = $request->input('mes', now()->month);
        $ano = $request->input('ano', now()->year);
        $dataAtual = Carbon::create($ano, $mes, 1);
        
        $diasDoMes = collect();
        $totalDias = $dataAtual->daysInMonth;

        for ($i = 1; $i <= $totalDias; $i++) {
            $diasDoMes->push(Carbon::create($ano, $mes, $i));
        }

        //$igreja = auth()->guard('coordenador')->igreja; // ou passe como parâmetro
        
        // ou ->cultos se plural
        $cultos = collect($igreja?->cultos);
        $eventos = collect($igreja?->eventos);

        return view('perfil.coordenador.igreja.calendario_mensal', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'dataAtual' => $dataAtual,
            'diasDoMes' => $diasDoMes,
            'cultos' => $cultos,
            'eventos' => $eventos,
            'mesAnterior' => $dataAtual->copy()->subMonth(),
            'mesSeguinte' => $dataAtual->copy()->addMonth(),
        ]);
    }

}
