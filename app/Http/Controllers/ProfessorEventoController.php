<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Professor;
use Illuminate\Http\Request;

class ProfessorEventoController extends Controller
{
    //
    public function show (Professor $professor, Igreja $igreja, Evento $evento) {
        return view('perfil.professor.igreja.evento.show', ['evento' => $evento]);
    }
}
