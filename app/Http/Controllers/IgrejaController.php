<?php

namespace App\Http\Controllers;

use App\Enums\TipoIgreja;
use App\Http\Requests\IgrejaRequest;
use App\Models\Igreja;
use App\Services\IgrejaService;
use App\Services\ImagemService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Enum;

class IgrejaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $igrejas = Igreja::all();

        return view('admin.igreja.index', ['igrejas' => $igrejas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.igreja.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IgrejaRequest $request, IgrejaService $service)
    {
        //validar e salvar
        $igreja =  $service->criar($request->validated());

        return redirect()->route('admin.igreja.index')->with('success', "$igreja->nome cadastrada com sucesso!!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Igreja $igreja)
    {
        //carregar departamento
        $igreja->load('departamentoInfantil');

        return view('admin.igreja.show', ['igreja' => $igreja]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Igreja $igreja)
    {
        //
        return view('admin.igreja.edit', ['igreja' => $igreja]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IgrejaRequest $request, IgrejaService $service, Igreja $igreja)
    {
        $igreja = $service->atualizar($igreja, $request->validated());

        return redirect()->route('admin.igreja.index')->with('success', "$igreja->nome atualizada com sucesso!!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IgrejaService $service, Igreja $igreja)
    {
        $service->deletar($igreja);

        // Redireciona com uma mensagem de sucesso
        return redirect()->route('admin.igreja.index')->with('adv', 'Igreja removida com sucesso!');
    }

   
}
