<?php

namespace App\Http\Controllers;

use App\Enums\DiaSemana;
use App\Enums\StatusEscala;
use App\Models\Escala;
use App\Models\Professor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EscalaProfessorController extends Controller
{
    public function index(Request $request, Professor $professor) {
        
        $dataBase = $request->query('data') 
        ? Carbon::parse($request->query('data')) 
        : now();

        $inicioSemana = $dataBase->copy()->startOfWeek(); // segunda
        $fimSemana = $dataBase->copy()->endOfWeek(); // domingo

        $dias = collect(DiaSemana::cases());

        $escalas = Escala::with(['classe', 'culto'])
            ->where('professor_id', $professor->id)
            ->whereBetween('dt_escala', [$inicioSemana, $fimSemana])
            ->get()
            ->groupBy(function ($escala) {
                return $escala->dt_escala->toDateString();
            });
            
        return view('perfil.professor.escala.show', compact('professor', 'dias', 'escalas', 'inicioSemana', 'fimSemana'));
    }

    public function store (Professor $professor, Escala $escala) {
        return view ('perfil.professor.escala.store', ['professor' => $professor, 'escala' => $escala]);
    }

    //confirmar escala
    public function confirmarEscala(Professor $professor, Escala $escala) {

        $escala['status'] = StatusEscala::from(2); // StatusEscala::CONFIRMADO
        $escala->update();

        return redirect()->route('perfil.professor.escala.store', ['professor' => $professor, 'escala' => $escala]);
    }

    //não confirmar escala
    public function naoConfirmarEscala(Professor $professor, Escala $escala){
        $escala['status'] = StatusEscala::from(-2); // StatusEscala::NAO_CONFIRMADO
        $escala->update();

        return redirect()->route('perfil.professor.escala.store', ['professor' => $professor, 'escala' => $escala]);
    }

}
