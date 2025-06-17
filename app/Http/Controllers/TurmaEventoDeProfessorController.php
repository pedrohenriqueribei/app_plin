<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\EscalaEvento;
use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TurmaEventoDeProfessorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Professor $professor, EscalaEvento $escalaEvento ) : View
    {
        $checkInCriancas = CheckIn::where('evento_id', $escalaEvento->evento->id)
            ->with('crianca')
            ->get();

        //view
        return view ('perfil.professor.turma.evento.show', ['professor' => $professor, 'escala_evento' => $escalaEvento, 'checkinCriancas' => $checkInCriancas]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    //exibir informações do check-in e da criança
    public function criancaShow(Professor $professor, EscalaEvento $escala_evento, CheckIn $check_in) : View {
        return view('perfil.professor.turma.evento.crianca.show', ['professor' => $professor, 'escala_evento' => $escala_evento, 'check_in' => $check_in]);
    }

    //marcar presença
    public function presenca(Professor $professor, EscalaEvento $escala_evento, CheckIn $check_in) {
        if (!$escala_evento->esta_no_horario_do_evento) {
            return redirect()->back()->with('error','A chamada só pode ser feita no horário do culto, na data correta.');
        }

        // Se passou nas verificações, registra presença
        $check_in->presenca = true;
        $check_in->dt_presenca = now();
        $check_in->professor()->associate($professor);

        $check_in->update();

        return redirect()->back()->with('success', 'Presença confirmada com sucesso.');
    }

    //marcar falta
    public function falta(Professor $professor, EscalaEvento $escala_evento, CheckIn $check_in) {
        if (!$escala_evento->esta_no_horario_do_evento) {
            return redirect()->back()->with('error', 'A chamada só pode ser feita no horário do culto, na data correta.');
        }
        
        $check_in->presenca = false;
        $check_in->dt_presenca = now();
        $check_in->professor()->associate($professor);
        
        $check_in->update();

        return redirect()->back()->with('success', 'Falta marcada com sucesso.');
    }

    //atualizar observação do professor
    public function atualizarObservacaoProfessor(Request $request, Professor $professor, EscalaEvento $escala_evento, CheckIn $check_in) {
        //verifica se está no horaário de culto
        if (!$escala_evento->esta_no_horario_do_evento) {
            return redirect()->back()->with('error', 'A chamada só pode ser feita no horário do culto, na data correta.');
        }
        
        // Validação
        $validated = $request->validate([
            'observacao_professor' => 'nullable|string|max:255',
        ]);

        $check_in->observacao_professor = $validated['observacao_professor'];

        $check_in->update();

        return redirect()->back()->with('success', 'Observação atualizada com sucesso!!!');
    }
}
