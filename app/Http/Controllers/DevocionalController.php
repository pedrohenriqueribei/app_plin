<?php

namespace App\Http\Controllers;

use App\Enums\StatusDevocional;
use App\Http\Requests\DevocionalStoreRequest;
use App\Http\Requests\DevocionalStoreRequest as RequestsDevocionalStoreRequest;
use App\Http\Requests\DevocionalUpdateRequest;
use App\Models\Coordenador;
use App\Models\Devocional;
use App\Models\Igreja;
use App\Services\DevocionalService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use Throwable;

class DevocionalController extends Controller
{
    /**
     * Constructor
     */
    public function __construct(
        protected DevocionalService $devocionalService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Coordenador $coordenador, Igreja $igreja)
    {
        //buscar todos os devocionais por igreja
        $devocionais = Devocional::where('igreja_id', $igreja->id)->get();

        //buscar devocionais publicados e ativos
        $devocionais_ativos = Devocional::where('igreja_id', $igreja->id)
            ->whereDate('data_inicio', '<=', now())
            ->whereDate('data_fim', '>=', now())
            ->withCount('tarefas')
            ->paginate(9);

        return view('perfil.coordenador.gestao.coordenacao.devocional.index', compact('coordenador','igreja','devocionais','devocionais_ativos'));
    }

    public function publicados(Coordenador $coordenador, Igreja $igreja)
    {
        //buscar todos os devocionais por igreja
        $devocionais = Devocional::where('igreja_id', $igreja->id)
        ->with([
            'tarefas'
        ])
        ->withCount('tarefas')
        ->paginate(9);

        $devocionais_ativos = Devocional::where('igreja_id', $igreja->id)
            ->whereDate('data_inicio', '<=', now())
            ->whereDate('data_fim', '>=', now())
            ->get();

        return view('perfil.coordenador.gestao.coordenacao.devocional.publicados', compact('coordenador','igreja','devocionais', 'devocionais_ativos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Coordenador $coordenador, Igreja $igreja)
    {
        //
        return view('perfil.coordenador.gestao.coordenacao.devocional.create', compact('coordenador','igreja'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        DevocionalStoreRequest $request,
        Coordenador $coordenador,
        Igreja $igreja

    ) {

        try {

            $this->devocionalService->store(
                data: $request->validated(),
                coordenador: $coordenador
            );

            return redirect()
                ->route(
                    'perfil.coordenador.igreja.coordenacao.devocional.index',
                    compact('coordenador', 'igreja')
                )
                ->with(
                    'success',
                    'Devocional cadastrado com sucesso.'
                );

        } catch (Throwable $e) {

            //report($e);

            dd($e->getMessage());


            return back()
                ->withInput()
                ->with(
                    'error',
                    'Erro ao cadastrar devocional.'
                );
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(Coordenador $coordenador, Igreja $igreja, Devocional $devocional)
    {

        return view('perfil.coordenador.gestao.coordenacao.devocional.show', compact('coordenador', 'igreja', 'devocional'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coordenador $coordenador, Igreja $igreja, Devocional $devocional)
    {
        //
        return view('perfil.coordenador.gestao.coordenacao.devocional.edit', compact('coordenador','igreja','devocional'));
    }

    /**
     * Atualiza um devocional existente no banco de dados.
     */
    public function update(
        DevocionalUpdateRequest $request, 
        Coordenador $coordenador, 
        Igreja $igreja, 
        Devocional $devocional
    ) {
        $validated = $request->validated();

        // Mapeia o 'status' para a coluna 'status_devocional'
        $validated['status_devocional'] = $validated['status'];

        $this->devocionalService->update(
            devocional: $devocional, 
            data: $validated, 
            coordenador: $coordenador
        );

        return redirect()
            ->route('perfil.coordenador.igreja.coordenacao.devocional.index', compact('coordenador', 'igreja'))
            ->with('success', 'Devocional atualizado com sucesso!');
    }


    /**
     * Remove um devocional do banco de dados.
     */
    public function destroy(
        Coordenador $coordenador, 
        Igreja $igreja, 
        Devocional $devocional
    ) {
        // Executa a remoção e limpeza de imagens via Service
        $this->devocionalService->destroy($devocional);

        return redirect()
            ->route('perfil.coordenador.igreja.coordenacao.devocional.index', compact('coordenador', 'igreja'))
            ->with('success', 'Devocional e suas tarefas foram excluídos com sucesso!');
    }
}
