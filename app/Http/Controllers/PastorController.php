<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCivil;
use App\Http\Requests\PastorRequest;
use App\Models\Igreja;
use App\Models\Pastor;
use App\Services\ImagemService;
use App\Services\PastorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PastorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $pastores = Pastor::join('igrejas', 'pastores.igreja_id', '=', 'igrejas.id')
            ->orderBy('igrejas.nome')
            ->select('pastores.*') // Seleciona todas as colunas da tabela de pastores
            ->get();

        return view('admin.pastor.index', ['pastores' => $pastores]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //igrejas
        $igrejas = Igreja::all();

        return view('admin.pastor.create', ['igrejas' => $igrejas]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PastorRequest $request, PastorService $service)
    {
        //validar e salvar
        $pastor = $service->criar($request->validated());

        //redireciona
        return redirect()->route('admin.pastor.index')->with('success', "Perfil de Pastor(a) $pastor->primeiro_nome criado com sucesso!!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Pastor $pastor)
    {
        //igrejas
        $igrejas = Igreja::all();

        return view('admin.pastor.show', ['pastor' => $pastor, 'igrejas' => $igrejas]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pastor $pastor)
    {
        $igrejas = Igreja::all(); // Busca todas as igrejas do banco de dados
        return view('admin.pastor.edit', ['pastor' => $pastor, 'igrejas' => $igrejas]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PastorRequest $request, PastorService $service, Pastor $pastor)
    {
        //validação
        $pastor = $service->atualizar($pastor, $request->validated());

        //redireciona
        return redirect()->route('admin.pastor.show', ['pastor' => $pastor]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pastor $pastor)
    {
        //verifica se existe uma foto associada e remove do storage
        if($pastor->foto && Storage::disk('public')->exists($pastor)) {
            Storage::disk('public')->delete($pastor->foto);
        }

        //excluir o pastor
        $pastor->delete();

        //redirecionar
        return redirect()->route('admin.pastor.index')->with('sucess', 'Pastor removido com sucesso');
    }

    
}
