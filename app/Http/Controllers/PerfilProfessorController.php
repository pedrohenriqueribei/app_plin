<?php

namespace App\Http\Controllers;

use App\Enums\DiaSemana;
use App\Http\Requests\ProfessorRequest;
use App\Models\Escala;
use App\Models\Igreja;
use App\Models\Professor;
use App\Models\Reuniao;
use App\Services\ImagemService;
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

        $tarefas = $professor->tarefasPendentes()
            ->with('equipe.evento') // importante pra exibir contexto
            ->get();

        //exibir perfil do usuário logado professor
        return view('perfil.professor.show', compact('professor', 'tarefas'));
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
            ImagemService::delete($professor->foto);
            // Armazena nova foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_professores'
            );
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

    
    

}
