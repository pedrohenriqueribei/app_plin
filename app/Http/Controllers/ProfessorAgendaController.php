<?php

namespace App\Http\Controllers;

use App\Models\Igreja;
use App\Models\Professor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProfessorAgendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //agenda
    public function index(Request $request, Professor $professor, Igreja $igreja)
    {
        $month = $request->mes ?? now()->month;
        $year  = $request->ano ?? now()->year;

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

        return view('perfil.professor.igreja.agenda', [
            'dataAtual' => $dataAtual,
            'professor' => $professor,
            'igreja' => $igreja,
            'diasDoMes' => $diasDoMes,
            'agendaPorDia' => $agendaPorDia,
            'mesAtual' => $dataBase,
        ]);
    }

    /**
     * Agenda por dia
     */
    public function dia(Request $request, Professor $professor, Igreja $igreja)
    {
        // Se não houver data na request, assume hoje
        $dataSelecionada = $request->data ? Carbon::parse($request->data) : now();
        
        // Links de navegação
        $diaAnterior = $dataSelecionada->copy()->subDay()->format('Y-m-d');
        $proximoDia  = $dataSelecionada->copy()->addDay()->format('Y-m-d');

        $itens = collect();
        $nomeDiaSemana = strtolower($dataSelecionada->translatedFormat('l'));

        /*
        |--------------------------------------------------------------------------
        | 1. CULTOS (Fixos pelo dia da semana)
        |--------------------------------------------------------------------------
        */
        $cultos = $igreja->cultos()
            ->where('dia_da_semana', $nomeDiaSemana)
            ->get();

        foreach ($cultos as $culto) {
            $itens->push([
                'tipo'  => 'culto',
                'nome'  => $culto->nome,
                'hora'  => $culto->hr_inicio,
                'model' => $culto,
                'cor'   => 'blue'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 2. EVENTOS (Desta data específica)
        |--------------------------------------------------------------------------
        */
        $eventos = $igreja->eventos()
            ->whereDate('dt_inicio', $dataSelecionada)
            ->get();

        foreach ($eventos as $evento) {
            $itens->push([
                'tipo'  => 'evento',
                'nome'  => $evento->nome,
                'hora'  => $evento->hr_inicio->format('H:i'),
                'model' => $evento,
                'cor'   => 'green'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. REUNIÕES (Desta data específica)
        |--------------------------------------------------------------------------
        */
        $reunioes = $igreja->reunioes()
            ->whereDate('data', $dataSelecionada)
            ->get();

        foreach ($reunioes as $reuniao) {
            $itens->push([
                'tipo'  => 'reuniao',
                'nome'  => $reuniao->titulo,
                'hora'  => $reuniao->hora_inicio->format('H:i'),
                'model' => $reuniao,
                'cor'   => 'orange'
            ]);
        }

        // Ordena tudo por horário
        $agendaDoDia = $itens->sortBy('hora')->values();

        return view('perfil.professor.igreja.dia', [
            'professor'       => $professor,
            'igreja'          => $igreja,
            'dataSelecionada' => $dataSelecionada,
            'diaAnterior'     => $diaAnterior,
            'proximoDia'      => $proximoDia,
            'agendaDoDia'     => $agendaDoDia,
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
