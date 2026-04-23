<?php

namespace App\Http\Controllers;

use App\Http\Requests\CultoRequest;
use App\Models\Coordenador;
use App\Models\Crianca;
use App\Models\Culto;
use App\Models\Escala;
use App\Models\Igreja;
use App\Services\CultoService;
use App\Services\ImagemService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\View\View;

use function PHPUnit\Framework\isNull;
use function Symfony\Component\Clock\now;

class CultoController extends Controller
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
        //create
        return view('perfil.coordenador.igreja.culto.create', ['coordenador' => $coordenador, 'igreja' => $igreja]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CultoRequest $request, CultoService $service, Coordenador $coordenador, Igreja $igreja)
    {
        $culto = $service->criar($request->validated(), $igreja);

        return redirect()->route('perfil.coordenador.igreja.show', 
            [
                'coordenador' => $coordenador, 
                'igreja' => $igreja
            ])
            ->with('success', "Culto $culto->nome atualizado com sucesso!!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Coordenador $coordenador, Igreja $igreja, Culto $culto)
    {
        //carregar culto com os check-ins
        //$culto->load('checkins');
        return view('perfil.coordenador.igreja.culto.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coordenador $coordenador, Igreja $igreja, Culto $culto)
    {
        //
        return view('perfil.coordenador.igreja.culto.edit', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CultoRequest $request, CultoService $service, Coordenador $coordenador, Igreja $igreja, Culto $culto)
    {
        $culto = $service->atualizar($culto, $request->validated());

        return redirect()->route('perfil.coordenador.igreja.culto.show', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'culto' => $culto
        ])
        ->with('success', "Culto $culto->nome atualizado com sucesso!!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coordenador $coordenador, CultoService $service, Igreja $igreja, Culto $culto)
    {
        //excluir culto
        try {
            $service->deletar($culto);
            return redirect()->route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja ])->with('success', 'Culto excluído com sucesso!!');
        } catch(Exception $e) {
            return redirect()->back()->with('erro', 'Erro ao excluir culto: ' . $e->getMessage());
        }

    }

    //exibir check-ins do culto
    public function checkins(Request $request, Coordenador $coordenador, Igreja $igreja, Culto $culto){
        
        $data = $request->data;

        if (is_null($data)){
            $data = now();
        }

        $culto->load([
            'checkins' => function ($query) use ($data) {
                $query->whereDate('created_at', $data)
                    ->with(['crianca', 'mae', 'pai']);
            }
        ]);

        $escalasHoje = Escala::with(['professor', 'apoio'])
            ->whereDate('dt_escala', $data)
            ->where('igreja_id', $igreja->id)
            ->where('culto_id', $culto->id)
            ->get()
            ->keyBy('classe_id');
        
        $criancasDisponiveis = Crianca::whereDoesntHave('checkins', function ($query) use ($data) {
                $query->whereDate('created_at', $data);
            })
            ->orderBy('nome')
            ->get();
            
        return view('perfil.coordenador.igreja.culto.checkins.index', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'culto' => $culto,
            'escalas' => $escalasHoje,
            'criancasDisponiveis' => $criancasDisponiveis,
            'data' => $data
            ]);
    }
}
