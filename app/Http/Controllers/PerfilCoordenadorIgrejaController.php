<?php

namespace App\Http\Controllers;

use App\Models\Coordenador;
use App\Models\Igreja;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilCoordenadorIgrejaController extends Controller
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
     * coordenador ver classes
     * coordenador editar classes
     * coordenador pode ver dados da igreja -pastores -coordenadores -professores -turmas
    */
    public function show(Coordenador $coordenador, Igreja $igreja, Request $request) : View {
        
        $query = $coordenador->igreja->professores()->ativos()->orderBy('nome');

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where('nome', 'LIKE', "%{$searchTerm}%");
        }

        // Pagina o resultado (mantendo o filtro)
        $professores = $query->paginate(12);
        
        $coordenadores = Coordenador::ativos()
            ->where('igreja_id', $igreja->id)
            ->paginate(10);

        $igreja = Igreja::with(['coordenadores' => fn($q) => $q->ativos()])->findOrFail($igreja->id);

        return view('perfil.coordenador.igreja.show', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'classes' => $igreja->classeAlunos,
            'professores' => $professores,
            'hasSearch' => $request->filled('search'),
            'coordenadores' => $coordenadores
        ]);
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
}
