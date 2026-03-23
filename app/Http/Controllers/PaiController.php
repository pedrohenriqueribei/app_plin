<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCivil;
use App\Http\Requests\PaiStoreRequest;
use App\Http\Requests\PaiUpdateRequest;
use App\Models\Pai;
use App\Services\ImagemService;
use App\Services\PaiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar pais do banco
        $pais = Pai::all();

        return view('admin.pai.index', ['pais' => $pais]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PaiStoreRequest $request, PaiService $service)
    {
        $service->criar($request->validated());

        return redirect()->route('admin.pai.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pai $pai)
    {
        //buscar os filhos 
        $filhos = $pai->filhos;

        //direcionar para a view de visualização
        return view('admin.pai.show', ['pai' => $pai, 'filhos' => $filhos]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pai $pai)
    {
        //direcionar para view de edição
        return view('admin.pai.edit', ['pai' => $pai]);
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(PaiUpdateRequest $request, Pai $pai, PaiService $service)
    {
        $service->atualizar($pai, $request->validated());

        return redirect()
            ->route('admin.pai.show', $pai)
            ->with('success', 'Cadastro atualizado com sucesso!');
    }
        

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pai $pai, PaiService $service)
    {
        $service->deletar($pai);

        return redirect()
            ->route('admin.pai.index')
            ->with('success', 'Pai removido com sucesso!');
    }
    
}
