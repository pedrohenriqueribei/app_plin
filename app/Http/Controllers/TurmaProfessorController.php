<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\Escala;
use App\Models\Professor;
use Illuminate\Http\Request;

class TurmaProfessorController extends Controller
{
    //exibir todas as turmas vinculadas ao professor
    public function index(Professor $professor, Escala $escala){

    }
    
    //exibir a turma do dia do professor escalado
    public function store(Professor $professor, Escala $escala){
        $dateEscala = \Carbon\Carbon::parse($escala->dt_escala)->toDateString();


        $checkinCriancas = CheckIn::where('id', $escala->classe_id)
            ->whereDate('created_at', $dateEscala) // certifique-se que a coluna seja "data" ou "dt_checkin"
            ->with('crianca') // carrega os dados da criança
            ->get();

        return view('perfil.professor.turma.store', ['professor' => $professor, 'escala' => $escala, 'checkinCriancas' => $checkinCriancas]);
    }
}
