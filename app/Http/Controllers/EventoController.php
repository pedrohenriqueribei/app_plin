<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventoRequest;
use App\Models\Coordenador;
use App\Models\Evento;
use App\Models\Igreja;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventoController extends Controller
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
    public function create(Coordenador $coordenador, Igreja $igreja) : View
    {
        //mandar para view
        return view('perfil.coordenador.igreja.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EventoRequest $request, Coordenador $coordenador, Igreja $igreja)
    {
        $evento = new Evento($request->all());

        $evento['igreja_id'] = $igreja->id;

        //verifica e armazena o banner
        if($request->hasFile('banner')){
            $path = $request->file('banner')->store('banners_eventos', 'public');
            $evento['banner'] = $path;
        }

        $evento->save();

        return view('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja])
            ->with('success', 'Evento cadastrado com sucesso!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Coordenador $coordenador, Igreja $igreja, Evento $evento)
    {
        //
        return view('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]);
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
