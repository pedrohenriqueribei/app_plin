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
            ->whereBetween('dt_escala', [$inicioSemana, $fimSemana])
            ->where(function ($query) use ($professor) {
                $query->where('professor_id', $professor->id)
                    ->orWhere('professor_apoio', $professor->id);
            })
            ->get();

        $escalasSemApoio = Escala::with(['classe', 'culto'])
            ->whereBetween('dt_escala', [$inicioSemana, $fimSemana])
            ->whereNull('professor_apoio')
            ->get();

        $escalasEvento = EscalaEvento::with(['classe', 'evento'])
            ->where('professor_id', $professor->id)
            ->where('professor_apoio', $professor->id)
            ->whereBetween('dt_escala', [$inicioSemana, $fimSemana])
            ->get();
        
        //dd($escalasCulto);
        return view('perfil.professor.escala.index', compact(
            'professor', 'dias', 'escalasCulto', 'escalasEvento', 'inicioSemana', 'fimSemana', 'escalasSemApoio'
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

    //excluir escala
    public function destroy(Professor $professor, Escala $escala) {
        //tem que verificar se a escala é no futuro e 
        //se foi o proprio professor que criou a escala (pode excluir)
        //se a escala foi criada por um coordenador, o professor não pode ter permissão de excluir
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
                ->with('error', 'Não é possível confirmar uma escala com data que já passou.');
        }

        // Verifica se o status atual é ESCALADO se for titular
        if ($escala->professor_id == $professor->id) {
            if ($escala->status !== StatusEscala::ESCALADO && $escala->status !== StatusEscala::NAO_CONFIRMADO) {
                return redirect()
                    ->route('perfil.professor.escala.show', ['professor' => $professor, 'escala' => $escala])
                    ->with('error', 'A escala só pode ser confirmada se estiver com o status "Escalado".');
            }
        }

        //verifica se o status_apoio é ESCALADO (se for apoio)
        if ($escala->professor_apoio == $professor->id) {
            if ($escala->status_apoio !== StatusEscala::ESCALADO && $escala->status_apoio !== StatusEscala::NAO_CONFIRMADO) {
                return redirect()
                    ->route('perfil.professor.escala.show', ['professor' => $professor, 'escala' => $escala])
                    ->with('error', 'A escala só pode ser confirmada se estiver com o status "Escalado".');
            }
        }

        //se é professor atualiza o status
        if ($escala->professor_id == $professor->id) {
            $escala->update([
                'status' => StatusEscala::CONFIRMADO,
                'dt_checkin' => Carbon::now(),
            ]);
        }

        //se é apoio atualiza status_apoio
        if ($escala->professor_apoio == $professor->id) {
            $escala->update([
                'status_apoio' => StatusEscala::CONFIRMADO,
                'dt_checkin' => Carbon::now(),
            ]);
        }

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

        // Verifica se o status (titular) atual pode ser alterado
        if ($professor == $escala->professor && !$escala->podeAlterarStatus()) {
            return redirect()
                ->route('perfil.professor.escala.show', ['professor' => $professor, 'escala' => $escala])
                ->with('error', 'O Status do professor não pode ser alterado!');
        }

        //verifica se o status (apoio) pode ser alterado
        if($professor == $escala->apoio && !$escala->podeAlterarStatusApoio()) {
            return redirect()
                ->route('perfil.professor.escala.show', ['professor' => $professor, 'escala' => $escala])
                ->with('error', 'O Status do professor de apoio não pode ser alterado!');
        }

        //se é professor atualiza o status
        if ($escala->professor_id == $professor->id) {
            $escala->update([
                'status' => StatusEscala::NAO_CONFIRMADO,
                'dt_checkin' => Carbon::now(),
            ]);
        }

        //se é apoio atualiza status_apoio
        if ($escala->professor_apoio == $professor->id) {
            $escala->update([
                'status_apoio' => StatusEscala::NAO_CONFIRMADO,
                'dt_checkin' => Carbon::now(),
            ]);
        }
        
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

    public function definirApoio(Professor $professor, Escala $escala){
        if($professor == $escala->professor){
            return redirect()
            ->back()
            ->with('adv', 'Você não pode ser apoio na turma onde é professor titular de sala.');
        }

        $escala->update([
            'professor_apoio' => $professor->id
        ]);

        return redirect()
            ->back()
            ->with('success', 'Você foi definido com professor de apoio desta turma');
    }

}
