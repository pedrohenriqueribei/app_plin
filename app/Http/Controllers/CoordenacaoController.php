<?php

namespace App\Http\Controllers;

use App\Models\Coordenador;
use App\Models\Igreja;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CoordenacaoController extends Controller
{
    public function agenda(Request $request, Coordenador $coordenador, Igreja $igreja)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year ?? now()->year;

        $dataBase = Carbon::create($year, $month, 1);
        $dataAtual = $dataBase;

        $inicioMes = $dataBase->copy()->startOfMonth();
        $fimMes    = $dataBase->copy()->endOfMonth();

        /*
        |--------------------------------------------------------------------------
        | Dias do calendário (com ajuste de semana)
        |--------------------------------------------------------------------------
        */
        $inicioCalendario = $inicioMes->copy()->startOfWeek(); // domingo
        $fimCalendario    = $fimMes->copy()->endOfWeek();     // sábado

        $diasDoMes = collect();

        $diaAtual = $inicioCalendario->copy();

        while ($diaAtual <= $fimCalendario) {
            $diasDoMes->push($diaAtual->copy());
            $diaAtual->addDay();
        }

        /*
        |--------------------------------------------------------------------------
        | Buscar apenas eventos do mês
        |--------------------------------------------------------------------------
        */
        $eventos = $igreja->eventos()
            ->whereBetween('dt_inicio', [$inicioMes, $fimMes])
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Cultos (fixos por dia da semana)
        |--------------------------------------------------------------------------
        */
        $cultos = $igreja->cultos()->get();

        /*
        |--------------------------------------------------------------------------
        | Reuniões do mês
        |--------------------------------------------------------------------------
        */
        $reunioes = $igreja->reunioes()
            ->whereBetween('data', [$inicioMes, $fimMes])
            ->get();
        
        /*
        |--------------------------------------------------------------------------
        | Montar agenda organizada
        |--------------------------------------------------------------------------
        */
        $agendaPorDia = [];

        foreach ($diasDoMes as $dia) {

            $itens = collect();
            $nomeDiaSemana = strtolower($dia->translatedFormat('l'));

            //CULTOS
            foreach ($cultos as $culto) {
                if (strtolower($culto->dia_da_semana->value) === $nomeDiaSemana) {
                    $itens->push([
                        'tipo' => 'culto',
                        'nome' => $culto->nome,
                        'hora' => $culto->hr_inicio,
                        'model' => $culto,
                    ]);
                }
            }

            //EVENTOS
            foreach ($eventos as $evento) {
                if ($evento->dt_inicio->isSameDay($dia)) {
                    $itens->push([
                        'tipo' => 'evento',
                        'nome' => $evento->nome,
                        'hora' => $evento->hr_inicio->format('H:i'),
                        'model' => $evento,
                    ]);
                }
            }

            //REUNIÕES
            foreach ($reunioes as $reuniao) {
                if ($reuniao->data->isSameDay($dia)) {
                    $itens->push([
                        'tipo' => 'reuniao',
                        'nome' => $reuniao->titulo,
                        'hora' => $reuniao->hora_inicio->format('H:i'),
                        'model' => $reuniao,
                    ]);
                }
            }

            $agendaPorDia[$dia->format('Y-m-d')] = $itens->sortBy('hora')->values();
        }

        return view('perfil.coordenador.igreja.agenda', [
            'dataAtual' => $dataAtual,
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'diasDoMes' => $diasDoMes,
            'agendaPorDia' => $agendaPorDia,
            'mesAtual' => $dataBase,
        ]);
    }

}
