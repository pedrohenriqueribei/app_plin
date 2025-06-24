<?php

namespace App\Http\Controllers;

use App\Enums\StatusEscala;
use App\Http\Requests\EscalaEventoRequest;
use App\Models\ClasseAluno;
use App\Models\Coordenador;
use App\Models\EscalaEvento;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EscalaEventoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //view
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Coordenador $coordenador, Igreja $igreja, Evento $evento)
    {
        $professores = Professor::ativos()
            ->where('igreja_id', $igreja->id)
            ->get();

        $classes = ClasseAluno::where('igreja_id', $igreja->id)->get();

        //view
        return view ('perfil.coordenador.igreja.escala.evento.form', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'evento' => $evento,
            'professores' => $professores,
            'classes' => $classes,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EscalaEventoRequest $request, Coordenador $coordenador, Igreja $igreja, Evento $evento)
    {
        //dd($request->validated());
        //validação
        $dados = $request->validated();

        $dados['status'] = StatusEscala::ESCALADO;
        
        

        EscalaEvento::create($dados);
        
        return redirect()->route('perfil.coordenador.igreja.escala.evento.show', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'evento' => $evento
        ])->with('success', 'Escala para o evento criada com sucesso!');   
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Coordenador $coordenador, Igreja $igreja, Evento $evento)
    {
        //escala do evento
        $escalasEvento = EscalaEvento::where('evento_id', $evento->id)->get();

        // view
        return view('perfil.coordenador.igreja.escala.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escalas_evento' => $escalasEvento]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( Coordenador $coordenador, Igreja $igreja, Evento $evento, EscalaEvento $escalaEvento, Professor $professor)
    {
        $professores = Professor::ativos()
            ->where('igreja_id', $igreja->id)
            ->get();

        $classes = ClasseAluno::where('igreja_id', $igreja->id)->get();

        //view
        return view('perfil.coordenador.igreja.escala.evento.form', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'evento' => $evento, 
            'escala_evento' => $escalaEvento, 
            'professor' => $professor,
            'classes' => $classes,
            'professores' => $professores
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EscalaEventoRequest $request, Coordenador $coordenador, Igreja $igreja, Evento $evento, EscalaEvento $escalaEvento)
    {
        //
        $escalaEvento->update($request->validated());
        return redirect()->back()->with('success', 'Escala atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coordenador $coordenador, Igreja $igreja, Evento $evento, EscalaEvento $escala_evento, Professor $professor)
    {
        //
        $escala_evento['status'] = StatusEscala::CANCELADO;
        $escala_evento->delete();
        return redirect()->back()->with('success', "Escala CANCELADA para o professor $professor->nome");
    }

    //lançar presenca para professor
    public function lancarPresenca(Coordenador $coordenador, Igreja $igreja, Evento $evento, EscalaEvento $escala_evento, Professor $professor) {

        $escala_evento['status'] = StatusEscala::PRESENTE;
        $escala_evento->update();

        return redirect()->back()->with('success', "Lançado PRESENÇA para o professor $professor->nome");
    }

    //lançar falta para professor
    public function lancarFalta(Coordenador $coordenador, Igreja $igreja, Evento $evento, EscalaEvento $escala_evento, Professor $professor) {
        $escala_evento['status'] = StatusEscala::AUSENTE;
        $escala_evento->update();

        return redirect()->back()->with('success', "Lançado FALTA para o professor $professor->nome");
    }

    //substituir escala por outro professor
    public function formSubstituir (Coordenador $coordenador, Igreja $igreja, Evento $evento, EscalaEvento $escala_evento) {
        //carregar os professores da igreja do coordenador logado
        $professores = Professor::ativos()
            ->where('igreja_id', $igreja->id)
            ->get();
            
        //$eventos = Evento::where('igreja_id', $igreja->id)->get();
        $classes = ClasseAluno::where('igreja_id', $igreja->id)->get();

        return view('perfil.coordenador.igreja.escala.evento.form-substituir', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'evento' => $evento,
            'classes' => $classes,
            'professores' => $professores,
            'escala_evento' => $escala_evento
        ]);
    }

    //update para substituir escala evento
    public function updadeSubstituir (EscalaEventoRequest $request, Coordenador $coordenador, Igreja $igreja, Evento $evento, EscalaEvento $escala_evento) {

        //não atualizar o status da escala se for igual a ausente para gerenciar as faltas
        if($escala_evento->status != StatusEscala::AUSENTE) {
            $escala_evento->status = StatusEscala::SUBSTITUIDO;
            $escala_evento->update();
        }

        //validação
        $dados = $request->validated();

        // nova escala para outro professor
        $dados['status'] = StatusEscala::ESCALADO;
        $dados['igreja_id'] = $igreja->id;

        EscalaEvento::create($dados);


        return redirect()->back()->with('success','Professor substituído com sucesso!!');
    } 
}
