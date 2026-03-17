<?php

namespace App\Http\Controllers;

use App\Models\Culto;
use App\Models\Escala;
use App\Models\Igreja;
use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfessorCultoController extends Controller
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
    public function show(Request $request, Professor $professor, Igreja $igreja, Culto $culto) : View
    {
        //selecionar as escalas pelo dia
        $escalas = Escala::whereDate('dt_escala', $request->data)
            ->where('igreja_id', $igreja->id)
            ->where('culto_id', $culto->id)
            ->get();

        return view('perfil.professor.igreja.culto.show', ['professor' => $professor, 'igreja' => $igreja,'culto'=>$culto, 'escalas' => $escalas, 'data' => $request->data]);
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
