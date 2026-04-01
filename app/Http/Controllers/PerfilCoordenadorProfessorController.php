<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfessorRequest;
use App\Models\ClasseAluno;
use App\Models\Coordenador;
use App\Models\Igreja;
use App\Models\Professor;
use App\Services\ImagemService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilCoordenadorProfessorController extends Controller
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
    public function create(Coordenador $coordenador) : View 
    {
        //formulário para cadastrar professor
        $igrejas = Igreja::all();
        $classeAlunos = ClasseAluno::where('igreja_id', $coordenador->igreja->id)->get();

        return view('perfil.coordenador.professor.create', [
            'coordenador' => $coordenador, 
            'igrejas' => $igrejas, 
            'classeAlunos' => $classeAlunos,
            'professor' => new Professor()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProfessorRequest $request)
    {
        //salvar professor
        $professor = new Professor($request->all());

        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            $professor->foto = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_professores'
            );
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

    /**
     * Display the specified resource.
     */
    public function show(Coordenador $coordenador, Professor $professor)
    {
        // Garante que o professor pertence à mesma igreja do coordenador.
        // Isso adiciona uma camada de segurança e evita que um coordenador veja
        // professores de outras igrejas 
        if ($professor->igreja_id !== $coordenador->igreja_id) {
            abort(403, 'Acesso não autorizado.'); // Retorna um erro 403 se não pertencer.
        }

        // Carrega a igreja do professor para exibir informações da igreja, se necessário.
        $professor->load('igreja');

        //carrega as tarefas pendentes do professor
        $tarefas = $professor->tarefasPendentes()
            ->with('equipe.evento') // importante pra exibir contexto
            ->get();

        // Retorna a view 'perfil.coordenador.professor.show' com os dados do professor e do coordenador.
        return view('perfil.coordenador.professor.show', [
            'professor' => $professor,
            'coordenador' => $coordenador, // Passa o coordenador para a view, se precisar.
            'igreja' => $professor->igreja,
            'tarefas' => $tarefas
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coordenador $coordenador, Professor $professor)
    {
        //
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

    /**
     * Update the specified resource in storage.
     */
    public function update(ProfessorRequest $request, Coordenador $coordenador, Professor $professor)
    {
        //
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
            ImagemService::delete($professor->foto);
    
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_professores'
            );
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

        $tarefas = $professor->tarefasPendentes()
            ->with('equipe.evento') // importante pra exibir contexto
            ->get();

        // Retorna a view 'perfil.coordenador.professor.show' com os dados do professor e do coordenador.
        return view('perfil.coordenador.professor.show', [
            'professor' => $professor,
            'coordenador' => $coordenador, // Passa o coordenador para a view, se precisar.
            'igreja' => $professor->igreja,
            'tarefas' => $tarefas
        ])->with('success', "Perfil do professor ".$professor->primeiro_nome." atualizado com sucesso.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
