<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCivil;
use App\Http\Requests\MaeStoreRequest;
use App\Http\Requests\MaeUpdateRequest;
use App\Models\Mae;
use App\Services\MaeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class MaeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar todas as mães
        $maes = Mae::all();

        return view('admin.mae.index', ['maes' => $maes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.mae.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MaeStoreRequest $request, MaeService $maeService)
    {
        $maeService->store($request);
        
        return redirect()->route('admin.mae.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mae $mae)
    {
        //buscar os filhos 
        $filhos = $mae->filhos;

        return view('admin.mae.show', ['mae' => $mae, 'filhos' => $filhos]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mae $mae)
    {
        //
        return view('admin.mae.edit', ['mae' => $mae]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MaeUpdateRequest $request, Mae $mae, MaeService $maeService)
    {
        $maeService->update($mae, $request);

        return redirect()
            ->route('admin.mae.index')
            ->with('success', 'Dados atualizados com sucesso!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mae $mae)
    {
        // Verifica se há uma foto associada e remove do storage
        if ($mae->foto && Storage::disk('public')->exists($mae->foto)) {
            Storage::disk('public')->delete($mae->foto);
        }

        // Exclui a mãe do banco de dados
        $mae->delete();

        // Redireciona com uma mensagem de sucesso
        return redirect()->route('admin.mae.index')->with('success', 'Mãe removida com sucesso!');
    }

    
}
