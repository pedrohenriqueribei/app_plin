<?php

namespace App\Http\Controllers;

use App\Http\Requests\CriancaStoreRequest;
use App\Http\Requests\CriancaUpdateRequest;
use App\Models\Crianca;
use App\Services\CriancaService;
use Illuminate\Support\Facades\Storage;

class CriancaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar do banco
        $criancas = Crianca::all();

        return view('admin.crianca.index', ['criancas' => $criancas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.crianca.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CriancaStoreRequest $request, CriancaService $service)
    {
        // Validação
        // Pega todos os dados do formulário
        $crianca = $service->criar($request->validated());

        return redirect()->route('admin.crianca.index')->with('success', "Criança ".$crianca->primeiro_nome." de ".$crianca->idade_label."  cadastrado com sucesso!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Crianca $crianca)
    {
        //
        return view('admin.crianca.show', ['crianca' => $crianca]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Crianca $crianca)
    {
        return view('admin.crianca.edit', ['crianca' => $crianca]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CriancaUpdateRequest $request, CriancaService $service, Crianca $crianca)
    {
        // Validação
        // Pega todos os dados do formulário
        $crianca = $service->atualizar($crianca, $request->validated());

        return redirect()->back()->with('success', "Dados da criança: ".$crianca->primeiro_nome." atualizados com sucesso!!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Crianca $crianca)
    {
        // Verifica se há uma foto associada e remove do storage
        if ($crianca->foto && Storage::disk('public')->exists($crianca->foto)) {
            Storage::disk('public')->delete($crianca->foto);
        }

        // Exclui a criança do banco de dados
        $crianca->delete();

        // Redireciona com uma mensagem de sucesso
        return redirect()->route('admin.crianca.index')->with('success', 'Criança removida com sucesso!');
    }
}
