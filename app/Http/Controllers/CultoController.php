<?php

namespace App\Http\Controllers;

use App\Http\Requests\CultoRequest;
use App\Models\Coordenador;
use App\Models\Crianca;
use App\Models\Culto;
use App\Models\Escala;
use App\Models\Igreja;
use App\Services\ImagemService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
    public function store(CultoRequest $request, Coordenador $coordenador, Igreja $igreja)
    {
        $dados = $request->validated();
        //$dados = $request->all();

        //criar um culto
        $culto = new Culto($dados);

        //vincular a igreja
        $culto['igreja_id'] = $igreja->id;

        //verifica e armazena o banner
        if($request->hasFile('banner')){

            $dados['banner'] = ImagemService::saveAsWebp(
                $request->file('banner'),
                'banners_cultos'
            );
            
        }

        $culto = $culto->save();

        return redirect()->route('perfil.coordenador.igreja.show', [
            'coordenador' => $coordenador, 'igreja' => $igreja])
            ->with('success', 'Culto criado com sucesso.');;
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
    public function update(CultoRequest $request, Coordenador $coordenador, Igreja $igreja, Culto $culto)
    {
        //validação
        $dados = $request->validated();
        
        //verifica e armazena o banner
        if($request->hasFile('banner')){
           
            $dados['banner'] = ImagemService::saveAsWebp(
                $request->file('banner'),
                'banners_cultos'
            );
            
        }

        $culto->update($dados);

        return redirect()->route('perfil.coordenador.igreja.culto.show', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'culto' => $culto
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coordenador $coordenador, Igreja $igreja, Culto $culto)
    {
        //excluir culto
        try {
            $culto->delete();
            return redirect()->route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja ])->with('success', 'Culto excluído com sucesso!!');
        } catch(Exception $e) {
            return redirect()->back()->with('erro', 'Erro ao excluir culto: ' . $e->getMessage());
        }

    }

    //exibir check-ins do culto
    public function checkins(Coordenador $coordenador, Igreja $igreja, Culto $culto){
        
        $hoje = Carbon::today();

        $culto->load([
            'checkins' => function ($query) use ($hoje) {
                $query->whereDate('created_at', $hoje)
                    ->with(['crianca', 'mae', 'pai']);
            }
        ]);

        $escalasHoje = Escala::with(['professor', 'apoio'])
            ->whereDate('dt_escala', $hoje)
            ->where('igreja_id', $igreja->id)
            ->where('culto_id', $culto->id)
            ->get()
            ->keyBy('classe_id');
        
        $criancasDisponiveis = Crianca::whereDoesntHave('checkins', function ($query) use ($hoje) {
                $query->whereDate('created_at', $hoje);
            })
            ->orderBy('nome')
            ->get();
            
        return view('perfil.coordenador.igreja.culto.checkins.index', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'culto' => $culto,
            'escalas' => $escalasHoje,
            'criancasDisponiveis' => $criancasDisponiveis
            ]);
    }
}
