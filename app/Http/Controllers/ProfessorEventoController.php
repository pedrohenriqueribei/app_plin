<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Integrante;
use App\Models\Professor;
use Illuminate\Http\Request;

class ProfessorEventoController extends Controller
{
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
