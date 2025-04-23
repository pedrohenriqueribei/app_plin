<?php

namespace App\Http\Controllers;

use App\Models\Crianca;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CriancaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar do banco
        $criancas = Crianca::all();

        return view('crianca.index', ['criancas' => $criancas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('crianca.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validação
    $request->validate($this->regras(), $this->feedbacks());

    // Pega todos os dados do formulário
    $dados = $request->all();

    // Verifica e armazena a foto
    if ($request->hasFile('foto')) {
        $path = $request->file('foto')->store('fotos_criancas', 'public');
        $dados['foto'] = $path; // adiciona ao array
    }

    Crianca::create($dados); // agora inclui todos os dados, inclusive a foto

    return redirect()->route('crianca.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Crianca $crianca)
    {
        //
        return view('crianca.show', ['crianca' => $crianca]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Crianca $crianca)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Crianca $crianca)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Crianca $crianca)
    {
        //
    }

    //validação
    public function regras() {
        
        //calculo dinâmico da idade de até 11 anos
        $dataLimite = Carbon::now()->subYears(12)->format('Y-m-d'); 

        return [
            'nome' => 'required|string|min:10|max:250',
            'data_nasc' => 'required|date|after:' . $dataLimite . '|before:today',
            'sexo' => 'required|in:M,F',
            'membro' => 'nullable|boolean',
            'alergias' => 'nullable|string|max:500',
            'restricao_alimentar' => 'nullable|string|max:500',
            'pne' => 'required|boolean',
            'medicamentos' => 'nullable|string|max:500',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    //mensagem de validação
    public function feedbacks() {
        return [
            'required' => 'Este campo é obrigatório.',
            'min' => 'Informe o nome completo.',
            'max' => 'Até :max caracteres são permitidos.',
            'data_nasc.after' => 'A criança deve ter no máximo 11 anos.',
            'data_nasc.before' => 'A data de nascimento deve ser anterior à data atual.',
            'foto.image' => 'O arquivo deve ser uma imagem.',
            'foto.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg ou gif.',
            'foto.max' => 'A imagem deve ter no máximo 2MB.',
            'foto.required' => 'Foto é necessária para identificação'
        ];
    }
}
