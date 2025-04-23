<?php

namespace App\Http\Controllers;

use App\Models\Mae;
use Illuminate\Http\Request;

class MaeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar todas as mães
        $maes = Mae::all();

        return view('mae.index', ['maes' => $maes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('mae.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validação
        $request->validate($this->regras(), $this->feedbacks());

        // Pega todos os dados do formulário
        $dados = $request->all();

        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos_maes', 'public');
            $dados['foto'] = $path; // adiciona ao array
        }

        Mae::create($dados);

        return redirect()->route('mae.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mae $mae)
    {
        return view('mae.show', ['mae' => $mae]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mae $mae)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mae $mae)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mae $mae)
    {
        //
    }

    //validação
    public function regras() {
        return [
            'nome' => ['required', 'string', 'min:3', 'max:100'],
            'cpf' => ['required', 'string', 'size:14', 'unique:maes,cpf'], // Considerando máscara 999.999.999-99
            'telefone' => ['required', 'string', 'regex:/^\(\d{2}\)\s\d{5}-\d{4}$/'],
            'email' => ['nullable', 'email', 'max:100'],
            'data_nasc' => ['required', 'date', 'before:today'],
            'estado_civil' => ['required', 'in:solteira,casada,divorciada,viuva,uniao_estavel'],
            'membro' => ['required', 'boolean'],
            'batizada' => ['nullable', 'boolean'],
            'obreira' => ['nullable', 'boolean'],
            'lider' => ['nullable', 'boolean'],
            'membro_at' => ['nullable', 'date', 'after_or_equal:data_nasc', 'before_or_equal:today']
        ];
    }

    //mensagens
    public function feedbacks() {
        return [
            'required' => 'Este campo é obrigatório.',
            'min' => 'Valor mínimo não atingido.',
            'max' => 'Até :max caracteres são permitidos.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está em uso.',
            'cpf.size' => 'O CPF deve conter 14 caracteres (com pontuação).',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'telefone.regex' => 'O formato do telefone deve ser (99) 99999-9999.',
            'data_nasc.date' => 'Data de nascimento inválida.',
            'data_nasc.before' => 'A data de nascimento deve ser anterior a hoje.',
            'estado_civil.in' => 'Selecione um estado civil válido.',
            'membro.boolean' => 'Valor inválido para campo "Membro".',
            'batizada.boolean' => 'Valor inválido para campo "Batizada".',
            'obreira.boolean' => 'Valor inválido para campo "Obreira".',
            'lider.boolean' => 'Valor inválido para campo "Líder".',
            'membro_at.date' => 'Informe uma data válida.',
            'membro_at.after_or_equal' => 'A data de entrada como membro deve ser posterior à data de nascimento.',
            'membro_at.before_or_equal' => 'A data de entrada como membro não pode ser futura.',
            'membro_at.required_if' => 'Informe a data de entrada como membro.' 
        ];
    }
}
