<?php

namespace App\Http\Controllers;

use App\Enums\StatusEscala;
use App\Models\Culto;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Professor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProfessorCheckinController extends Controller
{
    private function getContext(Professor $professor, Igreja $igreja): array
    {
        $now = Carbon::now();
        $diaSemana = strtolower($now->locale('pt_BR')->dayName);
        $horaAtual = $now->format('H:i:s');
        $dataAtual = $now->format('Y-m-d');

        // Buscar culto ativo
        $culto = Culto::where('igreja_id', $igreja->id)
            ->where('dia_da_semana', $diaSemana)
            ->where('hr_inicio', '<=', $horaAtual)
            ->where('hr_fim', '>=', $horaAtual)
            ->first();

        $evento = null;
        if (!$culto) {
            $evento = Evento::where('dt_inicio', '<=', $dataAtual)
                ->where('dt_fim', '>=', $dataAtual)
                ->where('hr_inicio', '<=', $horaAtual)
                ->where('hr_fim', '>=', $horaAtual)
                ->first();
        }

        // Buscar escala do professor
        $escala = null;
        if ($culto) {
            $escala = $culto->escalas()
                ->where(function ($query) use ($professor) {
                    $query->where('professor_id', $professor->id)
                        ->orWhere('professor_apoio', $professor->id);
                })
                ->whereDate('dt_escala', Carbon::today())
                ->first();
        } elseif ($evento) {
            $escala = $evento->escalas()
                ->where('professor_id', $professor->id)
                ->first();
        }

        return compact('culto', 'evento', 'escala', 'horaAtual');
    }

    public function create(Professor $professor, Igreja $igreja)
    {
        $professor = auth()->guard('professor')->user()->id == $professor->id ? $professor : null;
        if (is_null($professor)) {
            abort(403, 'Acesso não autorizado.');
        }

        $context = $this->getContext($professor, $igreja);

        return view('perfil.professor.checkin', [
            'professor' => $professor,
            'igreja' => $igreja,
            'culto' => $context['culto'],
            'evento' => $context['evento'],
            'escala' => $context['escala'],
        ]);
    }

    public function store(Request $request, Professor $professor, Igreja $igreja)
    {
        $professor = auth()->guard('professor')->user()->id == $professor->id ? $professor : null;

        if (is_null($professor)) {
            abort(403, 'Acesso não autorizado.');
        }

        $context = $this->getContext($professor, $igreja);

        if (!$context['escala']) {
            return redirect()
                ->route('perfil.professor.escala.index', [$professor, $igreja])
                ->with('info', 'Você não possui escala para hoje.');
        }

        $inicio = $context['culto'] ? $context['culto']->hr_inicio : $context['evento']->hr_inicio;
        $fim    = $context['culto'] ? $context['culto']->hr_fim    : $context['evento']->hr_fim;

        if ($context['horaAtual'] < $inicio || $context['horaAtual'] > $fim) {
            return redirect()->back()->with('error', 'Check-in fora da janela de horário permitido.');
        }

        $escala = $context['escala'];

        //se é professor atualiza o status
        if ($escala->professor_id == $professor->id) {
            $escala->update([
                'status' => StatusEscala::PRESENTE,
                'dt_checkin' => Carbon::now(),
            ]);
        }

        //se é apoio atualiza status_apoio
        if ($escala->professor_apoio == $professor->id) {
            $escala->update([
                'status_apoio' => StatusEscala::PRESENTE,
                'dt_checkin' => Carbon::now(),
            ]);
        }

        return redirect()
            ->route('perfil.professor.escala.turma.show', [$professor, $escala])
            ->with('success', 'Check-in realizado com sucesso!');
    }
}