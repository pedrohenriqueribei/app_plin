<?php

namespace App\Http\Controllers;

use App\Models\Chamada;
use App\Models\CheckIn;
use App\Models\Igreja;
use Illuminate\Http\Request;

class DepartamentoMidiaController extends Controller
{
    //exibir painel de chamada de responsáveis no telão da igreja
    public function acionarResponsaveis(Igreja $igreja){
        $chamadas = Chamada::whereNull('propagada')
                    ->where('igreja_id', $igreja->id)
                    ->get();
        
        return view ('departamento.midia.chamadas.index', ['chamadas' => $chamadas]);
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
