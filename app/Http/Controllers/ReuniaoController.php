<?php

namespace App\Http\Controllers;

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

    //sitema de confirmação de participação
    public function confirmarPresenca(ReuniaoParticipante $participante)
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

        return back();
    }


}