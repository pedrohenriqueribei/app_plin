<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Integrante;
use App\Models\Professor;
use Illuminate\Http\Request;

class ProfessorEventoController extends Controller
{
    //exibir eventos para um professor
    public function index(Professor $professor, Igreja $igreja) 
    {
        $hoje = now()->toDateString(); // Retorna no formato 'YYYY-MM-DD'

        $eventos = Evento::where('igreja_id', $igreja->id)
            ->with(['escalaEventos.professor', 'escalaEventos.classe'])
            ->whereDate('dt_inicio_inscricoes', '<=', $hoje)
            ->whereDate('dt_limite_inscricoes', '>=', $hoje)
            ->orderBy('dt_inicio', 'asc')
            ->get();

        return view('perfil.professor.igreja.evento.index', compact('professor', 'igreja', 'eventos'));
    }

    //
    public function show (Professor $professor, Igreja $igreja, Evento $evento) {

        $minhaEquipe = Integrante::where('integrante_id', $professor->id)
            ->where('integrante_type', get_class($professor))
            ->whereHas('equipe', function($query) use ($evento) {
                $query->where('evento_id', $evento->id);
            })
            ->with('equipe') 
            ->first();

        return view('perfil.professor.igreja.evento.show', [
            'professor' => $professor, 
            'igreja' => $igreja, 
            'evento' => $evento, 
            'minhaEquipe' => $minhaEquipe // Nome que será usado na View
        ]);
    }
}
