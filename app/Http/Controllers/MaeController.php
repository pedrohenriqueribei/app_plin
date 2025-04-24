<?php

namespace App\Http\Controllers;

use App\Models\Mae;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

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
        $request->validate($this->regras(false), $this->feedbacks());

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
        return view('mae.edit', ['mae' => $mae]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mae $mae)
    {
        // Validação
        $request->validate($this->regras(true, $mae), $this->feedbacks());

        // Pega todos os dados do formulário
        $dados = $request->except('cpf');

        // Verifica e atualiza a foto, se houver uma nova
        if ($request->hasFile('foto')) {
            // Remove a foto antiga, se existir
            if ($mae->foto && Storage::disk('public')->exists($mae->foto)) {
                Storage::disk('public')->delete($mae->foto);
            }

            // Armazena a nova foto
            $path = $request->file('foto')->store('fotos_maes', 'public');
            $dados['foto'] = $path;
        }

        // Atualiza os dados
        $mae->update($dados);

        return redirect()->route('mae.show', ['mae' => $mae])->with('sucess', 'Cadastro atualizado com sucesso!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mae $mae)
    {
        // Verifica se há uma foto associada e remove do storage
        if ($mae->foto && Storage::disk('public')->exists($mae->foto)) {
            Storage::disk('public')->delete($mae->foto);
        }

        // Exclui a criança do banco de dados
        $mae->delete();

        // Redireciona com uma mensagem de sucesso
        return redirect()->route('mae.index')->with('success', 'Criança removida com sucesso!');
    }

    //validação
    public function regras($isUpdate = false, $mae = null) {
        $regras = [
            'nome' => ['required', 'string', 'min:3', 'max:100'],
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

        // na criação, a foto é obrigatória
        if (!$isUpdate) {
            $regras['cpf'] = 'required|string|size:14|unique:maes,cpf'; // Considerando máscara 999.999.999-99
            $regras['foto'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
        } else {
            $regras['cpf'] = ['nullable', 'string', 'size:14', Rule::unique('maes', 'cpf')->ignore($mae->id)]; // Ignora o próprio CPF na validação de unicidade
            $regras['foto'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
        }

        return $regras;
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
            'membro_at.required_if' => 'Informe a data de entrada como membro.',
            'foto.image' => 'O arquivo deve ser uma imagem.',
            'foto.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg ou gif.',
            'foto.max' => 'A imagem deve ter no máximo 2MB.',
            'foto.required' => 'Foto é necessária para identificação' 
        ];
    }
}
