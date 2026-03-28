<?php

namespace App\Http\Controllers;

use App\Models\Coordenador;
use App\Models\Equipe;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Integrante;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IntegrantesEquipeController extends Controller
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
    public function store(Request $request, $coordenador, $igreja, $evento, Equipe $equipe)
    {
        
        // validação básica
        $validated = $request->validate([
            'integrante_id' => 'required|integer',
            'integrante_type' => [
                'required',
                Rule::in([
                    \App\Models\Professor::class,
                    \App\Models\Coordenador::class,
                ])
            ],
        ]);

        // cria o integrante vinculado à equipe
        $integrante = new Integrante([
            'equipe_id' => $equipe->id,
        ]);

        $integrante->integrante_id   = $validated['integrante_id'];
        $integrante->integrante_type = $validated['integrante_type'];

        //verifica se já está na equipe
        $exists = Integrante::where('equipe_id', $equipe->id)
            ->where('integrante_id', $validated['integrante_id'])
            ->where('integrante_type', $validated['integrante_type'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Este integrante já está na equipe.');
        }

        $integrante->save();

        return redirect()
            ->route('perfil.coordenador.igreja.evento.equipe.show', [
                'coordenador' => $coordenador,
                'igreja'      => $igreja,
                'evento'      => $evento,
                'equipe'      => $equipe,
            ])
            ->with('success', 'Integrante adicionado com sucesso!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    public function destroy(Coordenador $coordenador, Igreja $igreja, Evento $evento, Equipe $equipe, Integrante $integrante)
    {
        // 🔒 Garantia: o integrante pertence à equipe
        if ($integrante->equipe_id != $equipe->id) {
            abort(403, 'Ação não autorizada.');
        }

        $integrante->delete();

        return redirect()
            ->route('perfil.coordenador.igreja.evento.equipe.show', [
                'coordenador' => $coordenador,
                'igreja'      => $igreja,
                'evento'      => $evento,
                'equipe'      => $equipe,
            ])
            ->with('success', 'Integrante removido com sucesso!');
    }
}
