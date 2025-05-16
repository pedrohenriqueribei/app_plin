<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\Coordenador;
use App\Models\Culto;
use App\Models\Igreja;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CuidadosEmCheckins extends Controller
{
    //página de sob cuidados
    public function alergicas(Coordenador $coordenador, Igreja $igreja, Culto $culto) : View {
        $hoje = Carbon::today();

        // Pega as classes da igreja
        $classes = $igreja->classeAlunos;
        
        $criancas_alergicas = CheckIn::whereDate('created_at', $hoje)
            ->where('culto_id', $culto->id)
            ->with(['crianca', 'mae', 'pai'])
            ->get()
            ->filter(fn($checkin) => $checkin->crianca && $checkin->crianca->hasAlergiaReal()
        );

        return view('perfil.coordenador.igreja.culto.checkins.aoscuidados.alergicas', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'culto' => $culto,
            'classes' => $classes,
            'criancas_alergicas' => $criancas_alergicas
        ]);
    }

    //crianças com restrição alimentar
    public function restricaoAlimentar(Coordenador $coordenador, Igreja $igreja, Culto $culto){
        $hoje = Carbon::today();

        // Pega as classes da igreja
        $classes = $igreja->classeAlunos;

        $criancas_restricao_alimentar = CheckIn::whereDate('created_at', $hoje)
            ->where('culto_id', $culto->id)
            ->with(['crianca', 'mae', 'pai'])
            ->get()
            ->filter(fn($checkin) => $checkin->crianca && $checkin->crianca->hasRestricaoAlimentarReal()
        );
            
        return view('perfil.coordenador.igreja.culto.checkins.aoscuidados.restricao-alimentar', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'culto' => $culto,
            'classes' => $classes,
            'criancas_restricao_alimentar' => $criancas_restricao_alimentar
        ]);
    }

    //crianças PNE
    public function pne(Coordenador $coordenador, Igreja $igreja, Culto $culto) : View {
        $hoje = Carbon::today();

        // Pega as classes da igreja
        $classes = $igreja->classeAlunos;

        $criancas_pne = CheckIn::whereDate('created_at', $hoje)
            ->where('culto_id', $culto->id)
            ->with(['crianca', 'mae', 'pai'])
            ->get()
            ->filter(fn($checkin) => $checkin->crianca && $checkin->crianca->hasPneReal()
        );

        return view('perfil.coordenador.igreja.culto.checkins.aoscuidados.pne', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'culto' => $culto,
            'classes' => $classes,
            'criancas_pne' => $criancas_pne
        ]);
    }

    //crianças medicadas
    public function medicadas(Coordenador $coordenador, Igreja $igreja, Culto $culto) : View {
        $hoje = Carbon::today();

        // Pega as classes da igreja
        $classes = $igreja->classeAlunos;
        
        $criancas_medicadas = CheckIn::whereDate('created_at', $hoje)
            ->where('culto_id', $culto->id)
            ->with(['crianca', 'mae', 'pai'])
            ->get()
            ->filter(fn($checkin) => $checkin->crianca && $checkin->crianca->hasMedicadasReal()
        );

        return view('perfil.coordenador.igreja.culto.checkins.aoscuidados.medicadas', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'culto' => $culto,
            'classes' => $classes,
            'criancas_medicadas' => $criancas_medicadas
        ]);
    }
}
