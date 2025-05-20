<?php

namespace App\Http\Controllers;

use App\Http\Requests\EscalaRequest;
use App\Models\ClasseAluno;
use App\Models\Coordenador;
use App\Models\Culto;
use App\Models\Escala;
use App\Models\Igreja;
use App\Models\Professor;
use DragonCode\Contracts\Cashier\Auth\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;

class EscalaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Coordenador $coordenador, Igreja $igreja)
    {
        //exibir apenas escalas da igreja do coordenador
        $escalas = Escala::with(['culto', 'classe', 'professor'])
            ->where('igreja_id', $igreja->id)->get();
        
        return view('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'escalas' => $escalas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Coordenador $coordenador, Igreja $igreja, Request $request)
    {
        //carregar os professores da igreja do coordenador logado
        $professores = Professor::where('igreja_id', $igreja->id)->get();
        $cultos = Culto::where('igreja_id', $igreja->id)->get();
        $classes = ClasseAluno::where('igreja_id', $igreja->id)->get();

        $cultoId = $request->input('culto');
        $dataEscala = $request->input('dt_escala');
        $culto = null;
        if($cultoId){
            $culto = Culto::find($cultoId);
        }

        return view('perfil.coordenador.igreja.escala.form', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'cultos' => $cultos,
            'classes' => $classes,
            'professores' => $professores,
            'culto' => $culto,
            'dt_escala' => $dataEscala
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EscalaRequest $request, Coordenador $coordenador, Igreja $igreja)
    {
        //validação
        $dados = $request->validated();

        // Se 'presente' não veio marcado, defina false explicitamente
        $dados['presente'] = $request->has('presente') ? true : false;
        $dados['igreja_id'] = $igreja->id;

        Escala::create($dados);

        return redirect()->route('perfil.coordenador.igreja.escala.index', [
            'coordenador' => $coordenador,
            'igreja' => $igreja
        ])->with('success','Escala criada com sucesso!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Coordenador $coordenador, Igreja $igreja, Escala $escala)
    {
        //
        $data = $request->query('data');
        $cultoId = $request->query('culto_id');

        $culto = Culto::findOrFail($cultoId);

        $escalas = Escala::with(['classe', 'professor'])
            ->whereDate('dt_escala', $data)
            ->where('culto_id', $culto->id)
            ->where('igreja_id', $igreja->id)
            ->get();

        return view('perfil.coordenador.igreja.escala.show', compact('coordenador', 'igreja','data', 'culto', 'escalas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coordenador $coordenador, Igreja $igreja, Escala $escala)
    {
        //carregar os professores da igreja do coordenador logado
        $professores = Professor::where('igreja_id', $igreja->id)->get();
        $cultos = Culto::where('igreja_id', $igreja->id)->get();
        $classes = ClasseAluno::where('igreja_id', $igreja->id)->get();

        return view('perfil.coordenador.igreja.escala.form', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'cultos' => $cultos,
            'classes' => $classes,
            'professores' => $professores,
            'escala' => $escala
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EscalaRequest $request, Coordenador $coordenador, Igreja $igreja, Escala $escala)
    {
        //validação
        $dados = $request->validated();

        $dados['presente'] = $request->has('presente') ? true : false;

        $escala->update($dados);

        return redirect()->route('perfil.coordenador.igreja.escala.index',[
            'coordenador' => $coordenador,
            'igreja' => $igreja
        ])->with('success','Escala atualizada com sucesso!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coordenador $coordenador, Igreja $igreja, Escala $escala)
    {
        //excluir
        $escala->delete();

        return redirect()->route('coordenador.igreja.escala.index', [$coordenador, $igreja])
            ->with('success', 'Escala excluída com sucesso!');
    }

    //lançar presença para o professor
    public function lancarPresenca(Coordenador $coordenador, Igreja $igreja, Escala $escala, Professor $professor){
        $escala['presenca'] = true;
        $escala->update();

        return redirect()->back();
    }
    //lançar falta para o professor
    public function lancarFalta(Coordenador $coordenador, Igreja $igreja, Escala $escala, Professor $professor){
        $escala['presenca'] = false;
        $escala->update();

        return redirect()->back();
    }
}
