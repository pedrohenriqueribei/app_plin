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

        // Verifica se a data atual é maior que a data da escala
        if (Carbon::today()->gt(Carbon::parse($escala->dt_escala))) {
            return redirect()
                ->route('perfil.professor.escala.store', ['professor' => $professor, 'escala' => $escala])
                ->with('error', 'Não é possível confirmar uma escala com data anterior à data atual.');
        }

        // Verifica se o status atual é ESCALADO
        if ($escala->status !== StatusEscala::ESCALADO->value && $escala->status !== StatusEscala::NAO_CONFIRMADO->value) {
            return redirect()
                ->route('perfil.professor.escala.store', ['professor' => $professor, 'escala' => $escala])
                ->with('error', 'A escala só pode ser confirmada se estiver com o status "Escalado".');
        }

        // Atualiza status
        $escala->update([
            'status' => StatusEscala::CONFIRMADO,
        ]);

        return redirect()
            ->route('perfil.professor.escala.store', ['professor' => $professor, 'escala' => $escala])
            ->with('success', 'Presença confirmada com sucesso.');
    }

    //não confirmar escala
    public function naoConfirmarEscala(Professor $professor, Escala $escala){
        // Verifica se a data atual é maior que a data da escala
        if (Carbon::today()->gt(Carbon::parse($escala->dt_escala))) {
            return redirect()
                ->route('perfil.professor.escala.store', ['professor' => $professor, 'escala' => $escala])
                ->with('error', 'Não é possível não confirmar uma escala com data anterior à data atual.');
        }

        // Verifica se o status atual é ESCALADO
        if ($escala->status !== StatusEscala::ESCALADO->value) {
            return redirect()
                ->route('perfil.professor.escala.store', ['professor' => $professor, 'escala' => $escala])
                ->with('error', 'A escala só pode ser ALTERADA se estiver com o status "Escalado".');
        }

        // Atualiza status
        $escala->update([
            'status' => StatusEscala::NAO_CONFIRMADO,
        ]);
        
        return redirect()->route('perfil.professor.escala.store', ['professor' => $professor, 'escala' => $escala])
            ->with('adv', "Você marcou como presença não confirmada");
    }

}
