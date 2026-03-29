<?php

namespace App\Http\Controllers;

use App\Models\Coordenador;
use App\Models\Equipe;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipeController extends Controller
{
    public function index(Coordenador $coordenador, Igreja $igreja, Evento $evento) : View
    {
        $equipes = $evento->equipes()->latest()->get();

        return view('perfil.coordenador.igreja.evento.equipe.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'equipes' => $equipes]);
    }

    public function create(Coordenador $coordenador, Igreja $igreja, Evento $evento) : View
    {
        return view('perfil.coordenador.igreja.evento.equipe.create', ['coordenador' => $coordenador, 'igreja' => $igreja,'evento' => $evento]);
    }

    public function store(Request $request, Coordenador $coordenador, Igreja $igreja, Evento $evento)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        $evento->equipes()->create($validated);

        return redirect()
            ->route('perfil.coordenador.igreja.evento.show', [$coordenador, $igreja, $evento])
            ->with('success', 'Equipe criada com sucesso!');
    }

    public function show(Coordenador $coordenador, Igreja $igreja, Evento $evento, Equipe $equipe)
    {
        $professores = Professor::ativos()
            ->where('igreja_id', $igreja->id)
            ->orderBy('nome')
            ->get();
        
        $coordenadores = Coordenador::where('igreja_id', $igreja->id)
            ->orderBy('nome')
            ->get();

        return view('perfil.coordenador.igreja.evento.equipe.show', compact('coordenador', 'igreja','evento', 'equipe', 'professores', 'coordenadores'));
    }

    public function edit(Coordenador $coordenador, Igreja $igreja, Evento $evento,  Equipe $equipe)
    {
        return view('perfil.coordenador.igreja.evento.equipe.edit', compact('coordenador', 'igreja','evento', 'equipe'));
    }

    public function update(Request $request, Coordenador $coordenador, Igreja $igreja, Evento $evento, Equipe $equipe)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        $equipe->update($validated);

        return redirect()
            ->route('perfil.coordenador.igreja.evento.equipe.show', compact('coordenador', 'igreja','evento', 'equipe'))
            ->with('success', 'Equipe atualizada!');
    }

    public function destroy(Coordenador $coordenador, Igreja $igreja, Evento $evento, Equipe $equipe)
    {
        $equipe->delete();

        return redirect()
            ->route('perfil.coordenador.igreja.evento.show', compact('coordenador', 'igreja','evento', 'equipe'))
            ->with('success', 'Equipe removida!');
    }
}
