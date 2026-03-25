<?php

namespace App\Http\Controllers;

use App\Enums\StatusParticipanteReuniao;
use App\Models\Igreja;
use App\Models\Professor;
use App\Models\Reuniao;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfessorReuniaoController extends Controller
{
    //
    public function show (Professor $professor, Igreja $igreja, Reuniao $reuniao) : View {
        //verifica se o professor está na reunião
        $participante = $reuniao->participante($professor);

        return view('perfil.professor.igreja.reuniao.show', [
            'professor' => $professor, 
            'igreja' => $igreja, 
            'reuniao' => $reuniao,
            'participante' => $participante
        ]);
    }

    /**
     * Professor confirmar presença na reuniao
     */
    public function confirmarPresenca(Professor $professor, Igreja $igreja, Reuniao $reuniao)
    {
        $participante = $reuniao->participante($professor);

        if (!$participante) {
            return back()->with('error', 'Professor não está na reunião!');
        }

        $participante->update([
            'status' => StatusParticipanteReuniao::CONFIRMADO,
            'confirmado_em' => now(),
        ]);

        return back()->with('success', 'Presença confirmada!');
    }
}
