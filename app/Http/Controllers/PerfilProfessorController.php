<?php

namespace App\Http\Controllers;

use App\Enums\DiaSemana;
use App\Http\Requests\ProfessorRequest;
use App\Models\Escala;
use App\Models\Igreja;
use App\Models\Professor;
use App\Models\Reuniao;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controller;

class PerfilProfessorController extends Controller
{

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $professor = $request->route('professor');

            if ($professor && Auth::guard('professor')->id() !== $professor->id) {
                abort(403, 'Acesso não autorizado.');
            }

            return $next($request);
        })->only(['index','show', 'edit', 'update', 'destroy', 'formPassword', 'updatePassword']); 
    }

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
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Professor $professor)
    {
        $professor->load('classeAlunos');

        //exibir perfil do usuário logado professor
        return view('perfil.professor.show', ['professor' => $professor]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Professor $professor)
    {
        //formulario de editar
        return view('perfil.professor.edit', ['professor' => $professor]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProfessorRequest $request, Professor $professor)
    {
        //validação
        $dados = $request->validated();

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            // Remove foto antiga se existir
            if ($professor->foto && Storage::disk('public')->exists($professor->foto)) {
                Storage::disk('public')->delete($professor->foto);
            }
            // Armazena nova foto
            $dados['foto'] = $request->file('foto')->store('fotos_professores', 'public');
        }

        $professor->update($dados);

        return redirect()->route('perfil.professor.show', ['professor' => $professor])->with('success', 'Dados atualizados com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Professor $professor)
    {
        //
        $professor->dt_saida = now();
        $professor->update();
        Auth::guard('professor')->logout(); // Desloga

        return redirect()->back()->with('success', 'Conta desativada');
    }

    //form atualizar senha
    public function formPassword(Professor $professor) {
        return view ('perfil.professor.password', ['professor' => $professor]);
    }

    //atualizar nova senha
    public function updatePassword (Request $request, Professor $professor) {
        // Validação
        $validated = $request->validate([
            'password'     => 'required|string|min:8|confirmed'
        ]);

        $professor->password = $validated['password'];

        $professor->update();

        Auth::guard('professor')->logout(); // Desloga

        return redirect()->route('perfil.professor.login')->with('success', 'Senha alterada sucesso!!');
    }

    //agenda
    public function agenda(Request $request, Professor $professor, Igreja $igreja)
    {
        $month = $request->mes ?? now()->month;
        $year  = $request->ano ?? now()->year;

        $dataBase = Carbon::create($year, $month, 1);
        $dataAtual = $dataBase;

        $inicioMes = $dataBase->copy()->startOfMonth();
        $fimMes    = $dataBase->copy()->endOfMonth();

        /*
        |--------------------------------------------------------------------------
        | Dias do mês
        |--------------------------------------------------------------------------
        */
        $diasDoMes = collect();

        $diaAtual = $inicioMes->copy();
        while ($diaAtual <= $fimMes) {
            $diasDoMes->push($diaAtual->copy());
            $diaAtual->addDay();
        }

        /*
        |--------------------------------------------------------------------------
        | Buscar apenas eventos do mês
        |--------------------------------------------------------------------------
        */
        $eventos = $igreja->eventos()
            ->whereBetween('dt_inicio', [$inicioMes, $fimMes])
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Cultos (fixos por dia da semana)
        |--------------------------------------------------------------------------
        */
        $cultos = $igreja->cultos()->get();

        /*
        |--------------------------------------------------------------------------
        | Reuniões do mês
        |--------------------------------------------------------------------------
        */
        $reunioes = $igreja->reunioes()
            ->whereBetween('data', [$inicioMes, $fimMes])
            ->get();
        
        /*
        |--------------------------------------------------------------------------
        | Montar agenda organizada
        |--------------------------------------------------------------------------
        */
        $agendaPorDia = [];

        foreach ($diasDoMes as $dia) {

            $itens = collect();
            $nomeDiaSemana = strtolower($dia->translatedFormat('l'));

            //CULTOS
            foreach ($cultos as $culto) {
                if (strtolower($culto->dia_da_semana) === $nomeDiaSemana) {
                    $itens->push([
                        'tipo' => 'culto',
                        'nome' => $culto->nome,
                        'hora' => $culto->hr_inicio,
                        'model' => $culto,
                    ]);
                }
            }

            //EVENTOS
            foreach ($eventos as $evento) {
                if ($evento->dt_inicio->isSameDay($dia)) {
                    $itens->push([
                        'tipo' => 'evento',
                        'nome' => $evento->nome,
                        'hora' => $evento->hr_inicio->format('H:i'),
                        'model' => $evento,
                    ]);
                }
            }

            //REUNIÕES
            foreach ($reunioes as $reuniao) {
                if ($reuniao->data->isSameDay($dia)) {
                    $itens->push([
                        'tipo' => 'reuniao',
                        'nome' => $reuniao->titulo,
                        'hora' => $reuniao->hora_inicio->format('H:i'),
                        'model' => $reuniao,
                    ]);
                }
            }

            $agendaPorDia[$dia->format('Y-m-d')] = $itens->sortBy('hora')->values();
        }

        return view('perfil.professor.igreja.agenda', [
            'dataAtual' => $dataAtual,
            'professor' => $professor,
            'igreja' => $igreja,
            'diasDoMes' => $diasDoMes,
            'agendaPorDia' => $agendaPorDia,
            'mesAtual' => $dataBase,
        ]);
    }
    

}
