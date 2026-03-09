<?php

namespace App\Http\Controllers;

use App\Enums\DiaSemana;
use App\Enums\StatusEscala;
use App\Http\Requests\EscalaRequest;
use App\Models\Culto;
use App\Models\Escala;
use App\Models\EscalaEvento;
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

        $escalasCulto = Escala::with(['classe', 'culto'])
            ->where('professor_id', $professor->id)
            ->whereBetween('dt_escala', [$inicioSemana, $fimSemana])
            ->get();

        $escalasEvento = EscalaEvento::with(['classe', 'evento'])
            ->where('professor_id', $professor->id)
            ->whereBetween('dt_escala', [$inicioSemana, $fimSemana])
            ->get();

        return view('perfil.professor.escala.index', compact(
            'professor', 'dias', 'escalasCulto', 'escalasEvento', 'inicioSemana', 'fimSemana'
        ));
    }

    //PROFESSOR SE ESCALAR
    public function create(Professor $professor) {
        $cultos = Culto::where('igreja_id', $professor->igreja->id)->get();
        
        return view('perfil.professor.escala.create', ['professor' => $professor, 'cultos' => $cultos]);
    }

    //SALVAR AUTO ESCALA DE PROFESSOR
    public function store(EscalaRequest $request, Professor $professor)
    {
        try {
            // Os dados já chegam validados pelo EscalaRequest
            $data = $request->validated();

            // Criamos a escala
            // O status 'Pendente' já vem do input hidden do formulário
            Escala::create($data);

            return redirect()
                ->route('perfil.professor.escala.index', ['professor' => $professor])
                ->with('success', 'Sua solicitação de escala foi enviada com sucesso! Aguarde a confirmação da coordenação.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ops! Ocorreu um erro ao processar sua escala. Tente novamente em instantes.');
        }
    }

    //exibi escala de culto
    public function show (Professor $professor, Escala $escala) {
        return view ('perfil.professor.escala.show', ['professor' => $professor, 'escala' => $escala]);
    }

    //exibi escala de evento
    public function showEscalaEvento(Professor $professor, EscalaEvento $escala_evento) {
        return view ('perfil.professor.escala.evento.show', ['professor' => $professor, 'escala_evento' => $escala_evento]);
    }

    //confirmar escala
    public function confirmarEscala(Professor $professor, Escala $escala) {

        // Verifica se a data atual é maior que a data da escala
        if (Carbon::today()->gt(Carbon::parse($escala->dt_escala))) {
            return redirect()
                ->route('perfil.professor.escala.show', ['professor' => $professor, 'escala' => $escala])
                ->with('error', 'Não é possível confirmar uma escala com data anterior à data atual.');
        }

        // Verifica se o status atual é ESCALADO
        if ($escala->status !== StatusEscala::ESCALADO && $escala->status !== StatusEscala::NAO_CONFIRMADO) {
            return redirect()
                ->route('perfil.professor.escala.show', ['professor' => $professor, 'escala' => $escala])
                ->with('error', 'A escala só pode ser confirmada se estiver com o status "Escalado".');
        }

        // Atualiza status
        $escala->update([
            'status' => StatusEscala::CONFIRMADO,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Escala confirmada com sucesso.');
    }

    //não confirmar escala
    public function naoConfirmarEscala(Professor $professor, Escala $escala){
        // Verifica se a data atual é maior que a data da escala
        if (Carbon::today()->gt(Carbon::parse($escala->dt_escala))) {
            return redirect()
                ->route('perfil.professor.escala.show', ['professor' => $professor, 'escala' => $escala])
                ->with('error', 'Não é possível não confirmar uma escala com data anterior à data atual.');
        }

        // Verifica se o status atual é ESCALADO
        if ($escala->status !== StatusEscala::ESCALADO) {
            return redirect()
                ->route('perfil.professor.escala.show', ['professor' => $professor, 'escala' => $escala])
                ->with('error', 'A escala só pode ser ALTERADA se estiver com o status "Escalado".');
        }

        // Atualiza status
        $escala->update([
            'status' => StatusEscala::NAO_CONFIRMADO,
        ]);
        
        return redirect()->route('perfil.professor.escala.show', ['professor' => $professor, 'escala' => $escala])
            ->with('adv', "Você marcou como presença não confirmada");
    }

    //confirmar escala de evento
    public function positivo(Professor $professor, EscalaEvento $escalaEvento) {
        //dd($escalaEvento);
        // Verifica se a data atual é maior que a data da escala
        if (Carbon::today()->gt(Carbon::parse($escalaEvento->dt_escala))) {
            return redirect()
                ->route('perfil.professor.escala.evento.show', ['professor' => $professor, 'escala_evento' => $escalaEvento])
                ->with('error', 'Não é possível confirmar uma escala com data anterior à data atual.');
        }

        // Verifica se o status atual é ESCALADO
        if ($escalaEvento->status != StatusEscala::ESCALADO ) {
            return redirect()
                ->route('perfil.professor.escala.evento.show', ['professor' => $professor, 'escala_evento' => $escalaEvento])
                ->with('error', 'A escala só pode ser confirmada se estiver com o status "Escalado".');
        }

        // Atualiza status
        $escalaEvento->update([
            'status' => StatusEscala::CONFIRMADO,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Escala no Evento confirmada com sucesso.');
    }

    //não confirmar escala de evento
    public function negativo(Professor $professor, EscalaEvento $escalaEvento){
        // Verifica se a data atual é maior que a data da escala
        if (Carbon::today()->gt(Carbon::parse($escalaEvento->dt_escala))) {
            return redirect()
                ->route('perfil.professor.escala.evento.show', ['professor' => $professor, 'escala_evento' => $escalaEvento])
                ->with('error', 'Não é possível não confirmar uma escala de evento com data anterior à data atual.');
        }

        // Verifica se o status atual é ESCALADO
        if ($escalaEvento->status !== StatusEscala::ESCALADO) {
            return redirect()
                ->route('perfil.professor.escala.evento.show', ['professor' => $professor, 'escala_evento' => $escalaEvento])
                ->with('error', 'A escala de evento só pode ser ALTERADA se estiver com o status "Escalado".');
        }

        // Atualiza status
        $escalaEvento->update([
            'status' => StatusEscala::NAO_CONFIRMADO,
        ]);
        
        return redirect()->route('perfil.professor.escala.evento.show', ['professor' => $professor, 'escala_evento' => $escalaEvento])
            ->with('adv', "Você marcou como presença não confirmada");
    }

}
