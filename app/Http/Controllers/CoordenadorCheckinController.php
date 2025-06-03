<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\ClasseAluno;
use App\Models\Coordenador;
use Illuminate\Http\Request;

class CoordenadorCheckinController extends Controller
{
    //
    public function store (Coordenador $coordenador, CheckIn $checkin){

        return view('perfil.coordenador.checkin.store', ['coordenador' => $coordenador, 'checkin' => $checkin]);
    }

    //atualizar turma da crianca pela idade
    public function atualizarTurma(Coordenador $coordenador, CheckIn $checkin) {
        // Encontrar a classe adequada pela idade
        $classe = ClasseAluno::where('idade_min', '<=', $checkin->crianca->idade)
            ->where('idade_max', '>=', $checkin->crianca->idade)
            ->first();

        if (!$classe) {
            return redirect()->back()->with('error', 'Nenhuma classe encontrada para a idade da criança.');
        }

        // Atualizar a classe do check-in
        $checkin->classe_id = $classe->id;
        $checkin->save();

        return redirect()->back()->with('success', "Turma atualizada para a criança: ".$checkin->crianca->nome." - Turma: $classe->nome");
    }
}
