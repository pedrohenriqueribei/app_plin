<?php

namespace App\Http\Controllers;

use App\Enums\StatusParticipanteReuniao;
use App\Http\Requests\ReuniaoRequest;
use App\Models\Coordenador;
use App\Models\Igreja;
use App\Models\Reuniao;
use App\Models\Professor;
use App\Models\ReuniaoParticipante;
use Illuminate\Http\Request;

class ReuniaoController extends Controller
{
    public function index($coordenador)
    {
        $reunioes = Reuniao::where('coordenador_id', $coordenador)
            ->latest('data')
            ->get();

        return view('perfil.coordenador.igreja.reunioes.index', compact('reunioes'));
    }

    public function create(Coordenador $coordenador, Igreja $igreja)
    {
        $professores = Professor::all();

        return view('perfil.coordenador.igreja.reuniao.create', compact('professores', 'coordenador', 'igreja'));
    }

    public function store(ReuniaoRequest $request, Coordenador $coordenador, Igreja $igreja)
    {
        

        Reuniao::create([
            'igreja_id' => $igreja->id,
            'coordenador_id' => $coordenador->id,
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'data' => $request->data,
            'hora_inicio' => $request->hora_inicio,
            'hora_fim' => $request->hora_fim,
            'local' => $request->local,
            'online' => $request->has('online'),
            'link_reuniao' => $request->link_reuniao,
            'tipo' => $request->tipo,
            'status' => 'agendada',
        ]);

        return redirect()
            ->route('perfil.coordenador.igreja.agenda.index', [$coordenador, $igreja])
            ->with('success', 'Reunião criada com sucesso!');
    }

    public function show(Coordenador $coordenador, Igreja $igreja, Reuniao $reuniao)
    {
        $reuniao->load('participantes');

        return view('perfil.coordenador.igreja.reuniao.show', compact(
            'coordenador',
            'igreja',
            'reuniao'
        ));
    }

    public function edit(Coordenador $coordenador, Igreja $igreja, Reuniao $reuniao)
    {
        // Segurança extra (boa prática)
        if ($reuniao->igreja_id !== $igreja->id) {
            abort(403);
        }

        return view('perfil.coordenador.igreja.reuniao.edit', compact(
            'coordenador',
            'igreja',
            'reuniao'
        ));
    }

    public function update(ReuniaoRequest $request, Coordenador $coordenador, Igreja $igreja, Reuniao $reuniao)
    {
        if (!$igreja->reunioes()->where('id', $reuniao->id)->exists()) {
            abort(404);
        }

        $reuniao->update($request->validated());

        return redirect()
            ->route('perfil.coordenador.igreja.reuniao.show', [
                $coordenador,
                $igreja,
                $reuniao
            ])
            ->with('success', 'Reunião atualizada com sucesso!');
    }

    public function destroy(Reuniao $reuniao)
    {
        $reuniao->delete();

        return back()->with('success', 'Reunião removida.');
    }

    //participantes da reunião  
    public function participantes(Coordenador $coordenador, Igreja $igreja, Reuniao $reuniao) 
    {
        $participantesDisponiveis = collect()
        ->merge(
            $igreja->professores->map(fn($p) => [
                'id' => $p->id,
                'nome' => $p->nome,
                'type' => \App\Models\Professor::class,
                'label' => 'Professor'
            ])
        )
        ->merge(
            $igreja->coordenadores->map(fn($c) => [
                'id' => $c->id,
                'nome' => $c->nome,
                'type' => \App\Models\Coordenador::class,
                'label' => 'Coordenador'
            ])
        )
        ->sortBy('nome') // Ordena por ordem alfabética (A-Z)
        ->values();     

        return view('perfil.coordenador.igreja.reuniao.participantes.index', compact('coordenador', 'igreja', 'reuniao', 'participantesDisponiveis'));
    }

    //adicionar convidado
    public function adicionarParticipante(Request $request, Coordenador $coordenador, Igreja $igreja, Reuniao $reuniao)
    {
        $request->validate([
            'participante_id' => 'required',
            'participante_type' => 'required'
        ]);

        $classe = $request->participante_type;

        if (!class_exists($classe)) {
            abort(400, 'Tipo inválido');
        }

        $usuario = $classe::findOrFail($request->participante_id);

        // evita duplicidade
        if ($reuniao->participantes()
            ->where('participante_id', $usuario->id)
            ->where('participante_type', $classe)
            ->exists()) {

            return back()->with('adv', 'Participante já está na reunião!');
        }

        $reuniao->participantes()->create([
            'participante_id' => $usuario->id,
            'participante_type' => $classe,
            'status' => StatusParticipanteReuniao::PENDENTE
        ]);

        return back()->with('success', 'Participante adicionado!');
    }

    /**
     * Adicionar todos os professores na reunião
     */
    public function adicionarTodosProfessores(Coordenador $coordenador, Igreja $igreja, Reuniao $reuniao)
    {
        // Buscar professores ativos da igreja
        $professores = $igreja->professores()
            ->ativos()
            ->pluck('id');

        $jaExistem = $reuniao->participantes()
            ->where('participante_type', \App\Models\Professor::class)
            ->pluck('participante_id');

        $novos = $professores->diff($jaExistem);

        foreach ($novos as $professorId) {

            $existe = $reuniao->participantes()
                ->where('participante_id', $professorId)
                ->where('participante_type', \App\Models\Professor::class)
                ->exists();

            if (!$existe) {
                $reuniao->participantes()->create([
                    'participante_id' => $professorId,
                    'participante_type' => \App\Models\Professor::class,
                    'status' => StatusParticipanteReuniao::PENDENTE
                ]);
            }
        }

        return back()->with('success', 'Professores adicionados com sucesso!');
    }


    //sitema de confirmação de participação
    public function confirmarPresenca(Coordenador $coordenador, Igreja $igreja, Reuniao $reuniao, ReuniaoParticipante $participante)
    {
        $participante->update([
            'status' => 'confirmado',
            'confirmado_em' => now(),
        ]);

        return back()->with('success', 'Presença confirmada!');
    }

    //marcar presença
    public function marcarPresente(ReuniaoParticipante $participante)
    {
        $participante->update([
            'status' => 'presente',
        ]);

        return back()->with('success', 'Presença marcada!');
    }


}