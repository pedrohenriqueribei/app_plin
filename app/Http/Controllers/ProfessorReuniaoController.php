<?php

namespace App\Http\Controllers;

use App\Models\Igreja;
use App\Models\Professor;
use App\Models\Reuniao;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfessorReuniaoController extends Controller
{
    //
    public function show (Professor $professor, Igreja $igreja, Reuniao $reuniao) : View {
        return view ('perfil.professor.igreja.reuniao.show', ['professor' => $professor, 'igreja' => $igreja, 'reuniao' => $reuniao]);
    }
}
