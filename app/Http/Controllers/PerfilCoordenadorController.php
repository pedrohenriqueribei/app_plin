<?php

namespace App\Http\Controllers;


use App\Models\Crianca;
use App\Models\Pai;
use App\Models\Mae;
use App\Enums\StatusEscala;
use App\Http\Requests\CoordenadorUpdateRequest;
use App\Http\Requests\ProfessorRequest;
use App\Models\CheckIn;
use App\Models\ClasseAluno;
use App\Models\Coordenador;
use App\Models\Escala;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\ParcelaInscricao;
use App\Models\Professor;
use App\Services\CoordenadorService;
use App\Services\ImagemService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Routing\Controller;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PerfilCoordenadorController extends Controller
{

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $coordenador = $request->route('coordenador');
            $professor   = $request->route('professor');

            // Garante que coordenador é model
            if (is_string($coordenador)) {
                $coordenador = \App\Models\Coordenador::find($coordenador);
            }

            // 🔐 1. Coordenador só acessa a si mesmo
            if ($coordenador && Auth::guard('coordenador')->id() !== $coordenador->id) {
                abort(403, 'Acesso não autorizado.');
            }

            // 🔐 2. Professor deve ser da mesma igreja
            if ($professor) {
                // se vier como id
                if (is_string($professor)) {
                    $professor = \App\Models\Professor::find($professor);
                }

                if (!$coordenador || !$professor || $professor->igreja_id !== $coordenador->igreja_id) {
                    abort(403, 'Professor não pertence à sua igreja.');
                }
            }

            return $next($request);
        })->only([
            'index','show', 'edit', 'update', 'destroy',
            'formPassword', 'updatePassword',
            'professorCreate', 'professorStore',
            'professorEdit', 'professorUpdate', 'professorShow',
            'igrejaShow', 'classeShow', 'checkinsHoje'
        ]);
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
    public function show(Coordenador $coordenador, Request $request): View
    {
        
        $escalas_nao_confirmadas = Escala::where('igreja_id', $coordenador->igreja->id)
            ->naoConfirmadas()
            ->get();

        $parcelas_aguardando = ParcelaInscricao::aguardandoConfirmacao()
            ->whereHas('inscricao', function ($query) use ($coordenador) {
                $query->where('igreja_id', $coordenador->igreja->id);
            })
            ->get();

        return view('perfil.coordenador.show', [
            'coordenador' => $coordenador,
            'igreja'      => $coordenador->igreja,
            'nao_confirmadas' => $escalas_nao_confirmadas,
            'aguardando'  => $parcelas_aguardando
        ]);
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
    public function update(CoordenadorUpdateRequest $request, CoordenadorService $service, Coordenador $coordenador)
    {
        //atualizar Coordenador
        $coordenador = $service->atualizar($coordenador, $request->validated());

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

    //exibir aniversariantes
    public function aniversariantes(Request $request, Coordenador $coordenador , Igreja $igreja )
    {
        $mes = max(1, min(12, (int) $request->get('mes', now()->month)));

        $data = Carbon::create()->month($mes);

        $criancas = Crianca::whereMonth('data_nasc', $mes)
            ->with('ultimoCheckin')
            ->get()
            ->map(function ($item) {
                return [
                    'nome' => $item->nome,
                    'data_nascimento' => $item->data_nasc,
                    'ultimo_checkin' => $item->ultimoCheckin?->created_at?->format('d/m/Y'),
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
                try {
                    return $item['data_nascimento']
                        ? Carbon::parse($item['data_nascimento'])->day
                        : 99;
                } catch (\Exception $e) {
                    return 99;
                }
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

    // App\Http\Controllers\CriancaController.php
    public function aniversariantesMes(Coordenador $coordenador , Igreja $igreja)
    {
        $mesAtual = Carbon::now()->month;

        $criancas = Crianca::whereHas('checkIns', function ($query) use ($igreja) {
                $query->where('igreja_id', $igreja->id);
            })
            ->whereMonth('data_nasc', $mesAtual)
            ->orderByRaw('DAY(data_nasc)')
            ->get();

        $professores = Professor::whereMonth('dt_nasc', $mesAtual)
            ->orderByRaw('DAY(dt_nasc)')
            ->where('igreja_id', $igreja->id)
            ->get();

        $coordenadores = Coordenador::whereMonth('dt_nasc', $mesAtual)
            ->orderByRaw('DAY(dt_nasc)')
            ->where('igreja_id', $igreja->id)
            ->get();

        return view('perfil.coordenador.igreja.aniversarios', compact('criancas', 'professores', 'coordenadores', 'coordenador', 'igreja', 'mesAtual'));

    }
}
