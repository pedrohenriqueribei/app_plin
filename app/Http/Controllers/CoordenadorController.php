<?php

namespace App\Http\Controllers;

use App\Models\Coordenador;
use Illuminate\Http\Request;

class CoordenadorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //selecionar todos coordenadores do banco
        $coordenadores = Coordenador::all();

        //direcionar para view index
        return view('coordenador.index', ['coordenadores' => $coordenadores]);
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
    public function show(Coordenador $coordenador)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coordenador $coordenador)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coordenador $coordenador)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coordenador $coordenador)
    {
        //
    }
}
