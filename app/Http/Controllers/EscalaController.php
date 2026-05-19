<?php

namespace App\Http\Controllers;

use App\Enums\StatusEscala;
use App\Http\Requests\EscalaCoordenadorRequest;
use App\Http\Requests\EscalaRequest;
use App\Models\ClasseAluno;
use App\Models\Coordenador;
use App\Models\Culto;
use App\Models\Escala;
use App\Models\EscalaEvento;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Professor;
use App\Services\EscalaCoordenadorService;
use App\Services\EscalaService;
use Carbon\Carbon;
use DragonCode\Contracts\Cashier\Auth\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Psy\TabCompletion\Matcher\ClassAttributesMatcher;

class EscalaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Coordenador $coordenador, Igreja $igreja, Request $request)
    {
        // Pega a data base (segunda da semana atual ou a passada via query)
        $dataBase = $request->query('data') 
            ? Carbon::parse($request->query('data')) 
            : now();

        $inicioSemana = $dataBase->copy()->startOfWeek();
        $fimSemana = $inicioSemana->copy()->endOfWeek();

        // Lista de classes da igreja
        $classes = ClasseAluno::where('igreja_id', $igreja->id)->get();

        // Cultos da igreja
        $cultos = Culto::where('igreja_id', $igreja->id)->get();

        // Escalas da semana
        $escalas = Escala::with(['classe', 'professor', 'culto'])
            ->where('igreja_id', $igreja->id)
            ->whereBetween('dt_escala', [$inicioSemana, $fimSemana])
            ->whereIn('status', StatusEscala::controle())
            ->get();

        // Agrupar escalas por tipo
        $escalasCulto = $escalas->whereNotNull('culto_id')->groupBy(function ($escala) {
            return \Carbon\Carbon::parse($escala->dt_escala)->format('Y-m-d');
        });

        
        $eventosSemana = Evento::whereBetween('dt_inicio', [$inicioSemana, $fimSemana])
            ->where('igreja_id', $igreja->id)
            ->with([
                'escalaEventos' => function ($query) use ($igreja) {
                    $query->whereHas('classe', function ($subQuery) use ($igreja) {
                        $subQuery->where('igreja_id', $igreja->id);
                    })
                    ->with(['professor', 'classe'])
                    ->whereIn('status', StatusEscala::positivos());
                }
            ])
            ->orderBy('dt_inicio')
            ->get();

        

        return view('perfil.coordenador.igreja.escala.index', compact(
            'coordenador',
            'igreja',
            'classes',
            'cultos',
            'inicioSemana',
            'fimSemana',
            'escalasCulto',
            'eventosSemana',
        ));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(Coordenador $coordenador, Igreja $igreja, Request $request)
    {
        //carregar os professores da igreja do coordenador logado
        $professores = Professor::ativos()
            ->where('igreja_id', $igreja->id)
            ->orderBy('nome')
            ->get();

                
        $cultos = Culto::where('igreja_id', $igreja->id)->get();
        $classes = ClasseAluno::where('igreja_id', $igreja->id)->get();

        $classe = null;

        if ($request->filled('classe_id')) {
            $classe = ClasseAluno::find($request->classe_id);
        }

        return view('perfil.coordenador.igreja.escala.form', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'cultos' => $cultos,
            'classes' => $classes,
            'professores' => $professores,
            'dt_escala' => $request->input('dt_escala'),
            'classe' => $classe,
            'culto' => $request->input('culto')
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EscalaCoordenadorRequest $request, Coordenador $coordenador, Igreja $igreja, EscalaCoordenadorService $escalaService)
    {
        //validação
        $dados = $request->validated();

        if($dados['professor_id']){
            $professor = Professor::findOrFail($dados['professor_id']);
        }
        else {
            $professor = Professor::findOrFail($dados['professor_apoio']);
        }

        try {
            $escalaService->criarOuAtualizar($dados);

            return redirect()->route('perfil.coordenador.igreja.escala.index', [
                'coordenador' => $coordenador,
                'igreja' => $igreja
            ])->with('success','Escala criada com sucesso!!');
        } catch (\Exception $e) {
            return back()->withErrors(['escala' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Coordenador $coordenador, Igreja $igreja, Escala $escala, Culto $culto)
    {
        //
        $data = $request->query('data');

        // carrega check-ins da data selecionada
        $culto->load([
            'checkins' => function ($query) use ($data) {
                $query->whereDate('created_at', Carbon::parse($data))
                    ->with(['crianca', 'mae', 'pai']);
            }
        ]);

        $escalasDoDia = Escala::with(['classe', 'professor'])
            ->whereDate('dt_escala', $data)
            ->where('culto_id', $culto->id)
            ->where('igreja_id', $igreja->id)
            ->get();

        $capacidade=0;
        //dd($culto->checkins->count());

        foreach($escalasDoDia as $escalaDia){
            $capacidade += $escalaDia->classe->capacidade_max;
        }
        
        if ($culto->checkins->count() > 0) {
            $capacidade = $capacidade / $culto->checkins->count();
        } else {
            $capacidade = 0; 
        }

        return view('perfil.coordenador.igreja.escala.show', compact('coordenador', 'igreja','data', 'culto', 'escalasDoDia', 'capacidade'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coordenador $coordenador, Igreja $igreja, Escala $escala)
    {
        //carregar os professores da igreja do coordenador logado
        $professores = Professor::ativos()
            ->where('igreja_id', $igreja->id)
            ->get();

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
    public function update(
        EscalaCoordenadorRequest $request,
        Coordenador $coordenador,
        Igreja $igreja,
        Escala $escala,
        EscalaCoordenadorService $service
    ) {

        try {

            $service->atualizar($escala, $request->validated());

            return redirect()->route('perfil.coordenador.igreja.escala.index', [
                'coordenador' => $coordenador,
                'igreja' => $igreja
            ])->with('success', 'Escala atualizada com sucesso!!');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coordenador $coordenador, Igreja $igreja, Escala $escala)
    {
        //excluir
        $escala->delete();

        return redirect()->back()
            ->with('success', 'Escala excluída com sucesso!');
    }

    //lançar presença para o professor
    public function lancarPresenca(Coordenador $coordenador, Igreja $igreja, Escala $escala, Professor $professor)
    {
        if ($escala->professor_id === $professor->id) {
            $escala->status = StatusEscala::PRESENTE;
        }

        if ($escala->professor_apoio === $professor->id) {
            $escala->status_apoio = StatusEscala::PRESENTE;
        }

        $escala->save();

        return redirect()->back()->with('success', "Lançado presença para o professor {$professor->nome}");
    }
    
    //lançar falta para o professor
    public function lancarFalta(Coordenador $coordenador, Igreja $igreja, Escala $escala, Professor $professor){
        if ($escala->professor_id === $professor->id) {
            $escala->status = StatusEscala::AUSENTE;
        }

        if ($escala->professor_apoio === $professor->id) {
            $escala->status_apoio = StatusEscala::AUSENTE;
        }

        $escala->update();

        return redirect()->back()->with('success', "Lançado falta para o professor $professor->nome");
    }

    //página de escalas não confirmadas pelo professor
    public function naoConfirmadas (Coordenador $coordenador, Igreja $igreja) {
        $escalas_culto = Escala::where('status', StatusEscala::NAO_CONFIRMADO)
            ->where('igreja_id', $igreja->id)
            ->get();

        $escalas_evento = EscalaEvento::where('status', StatusEscala::NAO_CONFIRMADO)
            ->where('igreja_id', $igreja->id)
            ->get();

        return view('perfil.coordenador.igreja.escala.naoconfirmados', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'escalas_culto' => $escalas_culto, 
            'escalas_evento' => $escalas_evento
        ]);
    }

    //página de escala pendente de confirmação
    public function pendenteConfirmacao(Coordenador $coordenador, Igreja $igreja) {

        $hoje = Carbon::today();

        $escalas_culto = Escala::where('status', StatusEscala::ESCALADO)
            ->where('igreja_id', $igreja->id)
            ->whereDate('dt_escala', '>=', $hoje)
            ->orderBy('dt_escala')
            ->get();

        $escalas_evento = EscalaEvento::where('status', StatusEscala::ESCALADO)
            ->where('igreja_id', $igreja->id)
            ->whereDate('dt_escala', '>=', $hoje)
            ->orderBy('dt_escala')
            ->get();

        return view('perfil.coordenador.igreja.escala.pendente_confirmacao', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'escalas_culto' => $escalas_culto, 
            'escalas_evento' => $escalas_evento
        ]);
    }

    //substituir escala por outro professor
    public function substituir (Coordenador $coordenador, Igreja $igreja, Escala $escala) {
        //carregar os professores da igreja do coordenador logado
        $professores = Professor::ativos()
            ->where('igreja_id', $igreja->id)
            ->get();

        $cultos = Culto::where('igreja_id', $igreja->id)->get();
        $classes = ClasseAluno::where('igreja_id', $igreja->id)->get();

        return view('perfil.coordenador.igreja.escala.substituir', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'cultos' => $cultos,
            'classes' => $classes,
            'professores' => $professores,
            'escala' => $escala
        ]);
    }
    //atualização de substituição de professor
    public function updateSubstituir (EscalaCoordenadorRequest $request, Coordenador $coordenador, Igreja $igreja, Escala $escala) {
        //não atualizar o status da escala se for igual a ausente para gerenciar as faltas
        if($escala->status != StatusEscala::AUSENTE) {
            $escala->status = StatusEscala::SUBSTITUIDO;
            $escala->update();
        }

        //validação
        $dados = $request->validated();

        // nova escala para outro professor
        $dados['status'] = StatusEscala::ESCALADO;
        $dados['igreja_id'] = $igreja->id;

        Escala::create($dados);


        return redirect()->route('perfil.coordenador.igreja.escala.index', [
            'coordenador' => $coordenador,
            'igreja' => $igreja
        ])->with('success','Professor substituído com sucesso!!');

    }

}
