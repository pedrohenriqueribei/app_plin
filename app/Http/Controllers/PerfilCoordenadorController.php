<?php

namespace App\Http\Controllers;


use App\Models\Crianca;
use App\Models\Pai;
use App\Models\Mae;
use App\Enums\StatusEscala;
use App\Http\Requests\ProfessorRequest;
use App\Models\CheckIn;
use App\Models\ClasseAluno;
use App\Models\Coordenador;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Professor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Routing\Controller;

class PerfilCoordenadorController extends Controller
{

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $coordenador = $request->route('coordenador');

            // Se vier como string (ID), converte manualmente para modelo
            if (is_string($coordenador)) {
                $coordenador = Coordenador::find($coordenador);
            }

            if ($coordenador && Auth::guard('coordenador')->id() !== $coordenador->id) {
                abort(403, 'Acesso não autorizado.');
            }

            return $next($request);
        })->only(['index','show', 'edit', 'update', 'destroy', 'formPassword', 'updatePassword', 'professorCreate', 'professorStore', 'professorEdit', 'professorUpdate', 'professorShow', 'igrejaShow', 'classeShow', 'checkinsHoje']); 
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //exibi todos os coordenadores
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //criar um coordenador
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //salvar um coordenador
    }

    /**
     * Display the specified resource.
     */
    public function show(Coordenador $coordenador) : View
    {
        // Carrega o coordenador e a igreja, incluindo os professores ordenados por nome.
        $coordenador->load(['igreja.professores' => function ($query) {
            $query->orderBy('nome');
        }]);

        //exibir coordenador
        return view('perfil.coordenador.show', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coordenador $coordenador) : View
    {
        /** estudar a possibilidade 
         * se o coordenador terá permissão de alterar a igreja
        */

        //igrejas
        $igrejas = Igreja::orderBy('nome')->get();

        return view('perfil.coordenador.edit', ['coordenador' => $coordenador, 'igrejas' => $igrejas]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coordenador $coordenador)
    {
        //atualizar Coordenador
        $coord_ctrl = new CoordenadorController();
        $coord_ctrl->update($request, $coordenador);

        return redirect()->route('perfil.coordenador.show', ['coordenador' => $coordenador]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coordenador $coordenador)
    {
        //desativar conta de coordenador
        $coordenador->dt_saida = now();
        $coordenador->update();
        Auth::guard('coordenador')->logout(); // Desloga

        return redirect()->route('home')->with('success', 'Conta desativada com sucesso!!');
    }

    //form atualizar senha
    public function formPassword(Coordenador $coordenador) {
        return view ('perfil.coordenador.password', ['coordenador' => $coordenador]);
    }

    //atualizar nova senha
    public function updatePassword (Request $request, Coordenador $coordenador) {
        // Validação
        $validated = $request->validate([
            'password'     => 'required|string|min:8|confirmed'
        ]);

        $coordenador->password = $validated['password'];

        $coordenador->update();

        Auth::guard('coordenador')->logout(); // Desloga

        return redirect()->route('perfil.coordenador.login')->with('success', 'Senha alterada sucesso!!');
    }

    //formulário para cadastrar professor
    public function professorCreate(Coordenador $coordenador) : View {
        $igrejas = Igreja::all();
        $classeAlunos = ClasseAluno::where('igreja_id', $coordenador->igreja->id)->get();

        return view('perfil.coordenador.professor.create', [
            'coordenador' => $coordenador, 
            'igrejas' => $igrejas, 
            'classeAlunos' => $classeAlunos,
            'professor' => new Professor()
        ]);
    }

    //salvar professor
    public function professorStore(ProfessorRequest $request) {

        $professor = new Professor($request->all());

        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos_professores', 'public');
            $professor['foto'] = $path; // adiciona ao array
        }

        $professor->save();

        //inclui os campos de created_at e updated_ad da tabela pivot relacionamento
        if ($request->has('classe_alunos')) {
            $now = now();
            $classeAlunos = [];
    
            foreach ($request->classe_alunos as $id) {
                $classeAlunos[$id] = [
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
    
            $professor->classeAlunos()->attach($classeAlunos);
        }

        return redirect()->route('perfil.coordenador.show', ['coordenador' => auth()->guard('coordenador')->user()]);
    }

    //coordenador visualizar professor
    public function professorShow(Coordenador $coordenador, Professor $professor){
        // Garante que o professor pertence à mesma igreja do coordenador.
        // Isso adiciona uma camada de segurança e evita que um coordenador veja
        // professores de outras igrejas 
        if ($professor->igreja_id !== $coordenador->igreja_id) {
            abort(403, 'Acesso não autorizado.'); // Retorna um erro 403 se não pertencer.
        }

        // Carrega a igreja do professor para exibir informações da igreja, se necessário.
        $professor->load('igreja');

        // Retorna a view 'perfil.coordenador.professor.show' com os dados do professor e do coordenador.
        return view('perfil.coordenador.professor.show', [
            'professor' => $professor,
            'coordenador' => $coordenador, // Passa o coordenador para a view, se precisar.
        ]);
    }

    //coordenador editar professor
    public function professorEdit(Coordenador $coordenador, Professor $professor) : View {
        // Garante que o professor pertence à mesma igreja do coordenador.
        // Isso é importante para a segurança da aplicação.
        if ($professor->igreja_id !== $coordenador->igreja_id) {
            abort(403, 'Acesso não autorizado.');
        }

        // Carrega a igreja do professor, se precisar exibir dados da igreja no formulário
        $professor->load('igreja');

        $igrejas = Igreja::all();

        $classesAlunos = ClasseAluno::all();

        return view ('perfil.coordenador.professor.edit', [
            'coordenador' => $coordenador,
            'professor' => $professor, 
            'igrejas' => $igrejas,
            'classeAlunos' => $classesAlunos
        ]);
    }

    //coordenador atualizar professor
    public function professorUpdate(ProfessorRequest $request, Coordenador $coordenador, Professor $professor)
    {
        // Garante que o professor pertence à mesma igreja do coordenador
        if ($professor->igreja_id !== $coordenador->igreja_id) {
            abort(403, 'Acesso não autorizado.');
        }
    
        $dados = $request->except(['cpf', 'password']);
    
        // Se enviou nova senha, atualiza
        if ($request->filled('password')) {
            $dados['password'] = $request->input('password');
        }
        
        // Verifica e armazena nova foto (se enviada)
        if ($request->hasFile('foto')) {
            if ($professor->foto && Storage::disk('public')->exists($professor->foto)) {
                Storage::disk('public')->delete($professor->foto);
            }
    
            $path = $request->file('foto')->store('fotos_professores', 'public');
            $dados['foto'] = $path;
        }

        
        // Atualiza os dados do professor
        $professor->update($dados);
        
        //atualiza os campos de created_at e updated_ad da tabela pivot relacionamento
        if ($request->has('classe_alunos')) {
            $now = now();
            $classeAlunos = [];
    
            foreach ($request->classe_alunos as $id) {
                $classeAlunos[$id] = [
                    'updated_at' => $now,
                ];
            }
    
            // Atualiza os vínculos com timestamps
            $professor->classeAlunos()->sync($classeAlunos);
        } else {
            // Remove todas as classes caso nada tenha sido enviado
            $professor->classeAlunos()->detach();
        }

        return view('perfil.coordenador.professor.show', [
            'professor' => $professor,
            'coordenador' => $coordenador,
        ]);
    }   
    
    //coordenador ver classes
    //coordenador editar classes
    //coordenador pode ver dados da igreja -pastores -coordenadores -professores -turmas
    public function igrejaShow(Coordenador $coordenador, Igreja $igreja) : View {
        $cultos = Evento::all();
        return view('perfil.coordenador.igreja.show', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'classes' => $igreja->classeAlunos,
            'cultos' => $cultos
        ]);
    }

    //exibir a classe de alunos da igreja
    public function classeShow(Coordenador $coordenador, Igreja $igreja, ClasseAluno $classeAluno) {

        // Garante que a classe realmente pertence à igreja especificada
        if ($classeAluno->igreja_id !== $igreja->id) {
            abort(403, 'Classe não pertence à igreja especificada.');
        }

        //carrega os professores da classe
        $professores = $classeAluno->professores; 
        // Lazy load ou use ->load() se quiser otimizar
        //$classeAluno->load('professores');

        return view('perfil.coordenador.igreja.classe.show', [
            'coordenador' => $coordenador,
            'igreja' => $igreja, 
            'classeAluno' => $classeAluno, 
            'professores' => $professores
        ]);
    }

    //exibir check-ins de hoje
    public function checkinsHoje(Coordenador $coordenador, Igreja $igreja){
        $hoje = Carbon::today();

        //buscar os check-ins de hoje
        $checkins_culto = CheckIn::whereDate('created_at', $hoje)
            ->whereNotNull('culto_id')
            ->with(['culto', 'crianca', 'mae', 'pai']) // se quiser as relações na view
            ->get();

        $checkins_evento = CheckIn::whereDate('created_at', $hoje)
            ->whereNotNull('evento_id')
            ->with(['evento' , 'crianca' , 'mae' , 'pai'])
            ->get();

        return view ('perfil.coordenador.igreja.checkin_hoje', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'checkins_culto' => $checkins_culto,
            'checkins_evento' => $checkins_evento
        ]);
    }

    //exibir aniversariantes
    public function aniversariantes(Request $request, Coordenador $coordenador , Igreja $igreja )
    {
        $mes = (int) $request->get('mes', now()->month);

        $data = Carbon::create()->month($mes);

        $criancas = Crianca::whereMonth('data_nasc', $mes)
            ->with('ultimoCheckin')
            ->get()
            ->map(function ($item) {
                return [
                    'nome' => $item->nome,
                    'data_nascimento' => $item->data_nasc,
                    'ultimo_checkin' => $item->ultimoCheckin->created_at ? Carbon::parse($item->checkins_max_created_at)->format('d/m/Y') : null,
                    'tipo' => 'Criança',
                    'foto' => $item->foto ? asset('storage/' . $item->foto) : ''
                ];
            });

        
        $maes = Mae::whereMonth('data_nasc', $mes)
            ->get()
            ->map(function ($item) {
                return [
                    'nome' => $item->nome,
                    'data_nascimento' => $item->data_nasc,
                    'tipo' => 'Mãe',
                    'foto' => $item->foto ? asset('storage/' . $item->foto) : ''
                ];
            });

        $pais = Pai::whereMonth('data_nasc', $mes)
            ->get()
            ->map(function ($item) {
                return [
                    'nome' => $item->nome,
                    'data_nascimento' => $item->data_nasc,
                    'tipo' => 'Pai',
                    'foto' => $item->foto ? asset('storage/' . $item->foto) : ''
                ];
            });

        $professores = Professor::where('igreja_id', $igreja->id)
            ->whereMonth('dt_nasc', $mes)
            ->get()
            ->map(function ($item) {
                return [
                    'nome' => $item->nome,
                    'data_nascimento' => $item->dt_nasc,
                    'tipo' => 'Professor',
                    'foto' => $item->foto ? asset('storage/' . $item->foto) : ''
                ];
            });

        $coordenadores = Coordenador::where('igreja_id', $igreja->id)
            ->whereMonth('dt_nasc', $mes)
            ->get()
            ->map(function ($item) {
                return [
                    'nome' => $item->nome,
                    'data_nascimento' => $item->dt_nasc,
                    'tipo' => 'Coordenador',
                    'foto' => $item->foto ? asset('storage/' . $item->foto) : ''
                ];
            });

        $aniversariantes = collect()
            ->merge($criancas)
            ->merge($maes)
            ->merge($pais)
            ->merge($professores)
            ->merge($coordenadores)
            ->sortBy(function ($item) {
                return Carbon::parse($item['data_nascimento'])->day;
            })
            ->values();


        $mesAnterior = $data->copy()->subMonth()->month;
        $proximoMes = $data->copy()->addMonth()->month;

        return view('perfil.coordenador.igreja.aniversariantes', [
            'igreja' => $igreja,
            'coordenador' => $coordenador,
            'aniversariantes' => $aniversariantes,
            'mes' => $mes,
            'mesNome' => $data->translatedFormat('F'),
            'mesAnterior' => $mesAnterior,
            'proximoMes' => $proximoMes,
        ]);
    }
}
