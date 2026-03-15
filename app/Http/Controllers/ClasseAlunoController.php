<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClasseAlunoRequest;
use App\Models\ClasseAluno;
use App\Models\Igreja;
use App\Services\ImagemService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use PhpParser\Node\Expr\FuncCall;

class ClasseAlunoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $classeAlunos = ClasseAluno::all();
        return view('admin.classe-aluno.index', compact('classeAlunos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $igrejas = Igreja::all(); // Busca todas as igrejas do banco de dados

        return view('admin.classe-aluno.create', ['classeAluno' => new ClasseAluno(), 'igrejas' => $igrejas]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClasseAlunoRequest $request)
    {
        //validação
        $dados = $request->validated();

        // Verifica se existe o upload de foto
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $dados['foto'] = ImagemService::saveAsWebp(
            $request->file('foto'),
            'fotos_classealuno'
            );
        }

        ClasseAluno::create($dados);

        return redirect()->route('admin.classe-aluno.index')->with('success', 'Classe criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClasseAluno $classeAluno)
    {
        //
        return view('admin.classe-aluno.show', compact('classeAluno', ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClasseAluno $classeAluno)
    {
        $igrejas = Igreja::all(); // Busca todas as igrejas do banco de dados

        return view('admin.classe-aluno.edit', ['classeAluno' => $classeAluno, 'igrejas' => $igrejas]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClasseAlunoRequest $request, ClasseAluno $classeAluno)
    {
        //validação
        $dados = $request->validated();

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            // Remove foto antiga se existir
            ImagemService::delete($classeAluno->foto);

            // Armazena nova foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_classealuno'
            );
        }

        $classeAluno->update($dados);

        return redirect()->route('admin.classe-aluno.index')->with('success', 'Classe atualizada com sucesso!');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClasseAluno $classeAluno)
    {
        //deletar com softdeletes
        $classeAluno->delete();

        //redirecionar
        return redirect()->route('admin.classe-aluno.index')->with('success', 'Classe deletada com sucesso!');
    }

}
