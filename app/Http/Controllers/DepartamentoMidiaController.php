<?php

namespace App\Http\Controllers;

use App\Models\Chamada;
use App\Models\CheckIn;
use App\Models\Igreja;
use Illuminate\Http\Request;

class DepartamentoMidiaController extends Controller
{
    //exibir painel de chamada de responsáveis no telão da igreja
    public function acionarResponsaveis ()
    {
        $pendentes = Chamada::with([
                'checkin.crianca',
                'checkin.mae',
                'checkin.pai',
                'igreja'
            ])
            ->hoje()
            ->pendentes()
            ->latest()
            ->get();

        $realizados = Chamada::with([
                'checkin.crianca',
                'checkin.mae',
                'checkin.pai',
                'igreja'
            ])
            ->hoje()
            ->realizados()
            ->latest('updated_at')
            ->limit(20)
            ->get();

        // CONTADORES
        $pendentesCount = Chamada::whereDate('created_at', today())
            ->where('propagada', false)
            ->count();

        $noTelaoCount = Chamada::whereDate('created_at', today())
            ->where('propagada', true)
            ->where('atendida', false)
            ->count();

        $atendidasCount = Chamada::whereDate('created_at', today())
            ->where('atendida', true)
            ->count();
        
        return view('departamento.midia.chamadas.index', compact(
            'pendentes',
            'realizados',
            'pendentesCount',
            'noTelaoCount',
            'atendidasCount'
        ));
    }

    //exibir o acionamento único no painel de chamada do departamento de mídia
    public function show (Igreja $igreja, CheckIn $check_in, Chamada $chamada){
        //$chamada = Chamada::find($chamada->id);

        $chamada->propagada = true;
        $chamada->dt_propagacao = now();
        

        $chamada->update();

        return view('departamento.midia.chamadas.show', ['chamada' => $chamada]);
    }
}
