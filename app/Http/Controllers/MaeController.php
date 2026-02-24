<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCivil;
use App\Models\Mae;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class MaeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar todas as mães
        $maes = Mae::all();

        return view('admin.mae.index', ['maes' => $maes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.mae.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validação
        $request->validate($this->regras(false), $this->feedbacks());

        // Pega todos os dados do formulário
        $mae = new Mae($request->except('password'));

        //criptografar a senha
        $mae['password'] = Hash::make($request->password);

        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos_maes', 'public');
            $mae['foto'] = $path; // adiciona ao array
        }

        $mae->save() ;

        // Se houver dados de endereço no request, cria o endereço vinculado
        if ($request->has('endereco')) {
            $mae->endereco()->create($request->input('endereco'));
        }

        return redirect()->route('admin.mae.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mae $mae)
    {
        //buscar os filhos 
        $filhos = $mae->filhos;

        return view('admin.mae.show', ['mae' => $mae, 'filhos' => $filhos]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mae $mae)
    {
        //
        return view('admin.mae.edit', ['mae' => $mae]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mae $mae)
    {
        // Validação
        $request->validate($this->regras(true, $mae), $this->feedbacks());

        // Todos os dados do formulário
        $dados = $request->all();

        //criptografar a senha
        if($request->filled('password')) {
            $mae->password = Hash::make($request->password);
        }

        // Atualiza a foto, se for enviada uma nova
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos_maes', 'public');
            $dados['foto'] = $path;
        }

        // Atualiza os dados da mãe
        $mae->update([
            'nome' => $dados['nome'],
            //'cpf' => $dados['cpf'],  não atualiza CPF
            'telefone' => $dados['telefone'],
            'email' => $dados['email'],
            'data_nasc' => $dados['data_nasc'],
            'estado_civil' => $dados['estado_civil'],
            'membro' => $dados['membro'],
            'batizada' => $dados['batizada'],
            'obreira' => $dados['obreira'],
            'lider' => $dados['lider'],
            'membro_at' => $dados['membro_at'],
            'foto' => $dados['foto'] ?? $mae->foto,
        ]);

        // Atualiza ou cria o endereço relacionado
        if ($request->has('endereco')) {
            if ($mae->endereco) {
                $mae->endereco()->update($dados['endereco']);
            } else {
                $mae->endereco()->create($dados['endereco']);
            }
        }

        return redirect()->route('admin.mae.index')->with('success', 'Dados atualizados com sucesso!');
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

        // Exclui a mãe do banco de dados
        $mae->delete();

        // Redireciona com uma mensagem de sucesso
        return redirect()->route('admin.mae.index')->with('success', 'Mãe removida com sucesso!');
    }

    //validação
    public function regras($isUpdate = false, $mae = null) {
        $regras = [
            'nome' => ['required', 'string', 'min:3', 'max:100'],
            'telefone' => ['required', 'string', 'regex:/^\(\d{2}\)\s\d{5}-\d{4}$/'],
            'email' => ['nullable', 'email', 'max:100'],
            'data_nasc' => ['required', 'date', 'before:today'],
            'estado_civil' => ['required', new Enum(EstadoCivil::class)],
            'membro' => ['required', 'boolean'],
            'batizada' => ['nullable', 'boolean'],
            'obreira' => ['nullable', 'boolean'],
            'lider' => ['nullable', 'boolean'],
            'membro_at' => ['nullable', 'date', 'after_or_equal:data_nasc', 'before_or_equal:today'],

            'endereco.cep' => 'required|size:10',
            'endereco.logradouro' => 'required|string|max:255',
            'endereco.numero' => 'required|string|max:10',
            'endereco.bairro' => 'required|string|max:100',
            'endereco.cidade' => 'required|string|max:100',
            'endereco.estado' => 'required|string|size:2',
            'endereco.pais' => 'required|string|max:100',
            'endereco.complemento' => 'nullable|string|max:255',

            
        ];

        // na criação, a foto é obrigatória
        if (!$isUpdate) {
            $regras['cpf'] = 'nullable|string|size:14|unique:maes,cpf'; // Considerando máscara 999.999.999-99
            $regras['foto'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
            $regras['password'] = 'required|string|min:8|confirmed'; // 'confirmed' exige um campo 'password_confirmation'
        } else {
            $regras['cpf'] = ['nullable', 'string', 'size:14', Rule::unique('maes', 'cpf')->ignore($mae->id)]; // Ignora o próprio CPF na validação de unicidade
            $regras['foto'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
            $regras['password'] = ['nullable', 'string', 'min:8', 'confirmed'];
        }

        return $regras;
    }

    //mensagens
    public function feedbacks() {
        return [
            'required' => 'Este campo é obrigatório.',
            'min' => 'Valor mínimo de :min não atingido.',
            'max' => 'Até :max caracteres são permitidos.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está em uso.',
            
            'cpf.size' => 'O CPF deve conter 14 caracteres (com pontuação).',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            
            'telefone.regex' => 'O formato do telefone deve ser (99) 99999-9999.',
            'data_nasc.date' => 'Data de nascimento inválida.',
            'data_nasc.before' => 'A data de nascimento deve ser anterior a hoje.',
            'data_nasc.required' => 'A data de Nascimento é necessária',
            
            'estado_civil.required' => 'O campo Estado Civil é obrigatório.',
            'estado_civil.enum'     => 'O Estado Civil selecionado é inválido.',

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
            'foto.required' => 'Foto é necessária para identificação' ,

            'password.required' => 'A senha é obrigatório',
            'password.min' => 'A senha deve ter no mínimo 8 caracteres',
            'password.confirmed' => 'As senhas devem ser iguais',

            'endereco.cep.required' => 'O CEP é obrigatório.',
            'endereco.cep.size' => 'O CEP deve ter exatamente 10 caracteres.',

            'endereco.logradouro.required' => 'O logradouro é obrigatório.',
            'endereco.logradouro.max' => 'O logradouro não pode ter mais que 255 caracteres.',

            'endereco.numero.required' => 'O número do endereço é obrigatório.',
            'endereco.numero.max' => 'O número não pode ter mais que 10 caracteres.',

            'endereco.bairro.required' => 'O bairro é obrigatório.',
            'endereco.bairro.max' => 'O bairro não pode ter mais que 100 caracteres.',

            'endereco.cidade.required' => 'A cidade é obrigatória.',
            'endereco.cidade.max' => 'A cidade não pode ter mais que 100 caracteres.',

            'endereco.estado.required' => 'O estado é obrigatório.',
            'endereco.estado.size' => 'O estado deve ter exatamente 2 caracteres (ex: DF).',

            'endereco.pais.required' => 'O país é obrigatório.',
            'endereco.pais.max' => 'O país não pode ter mais que 100 caracteres.',
        ];
    }
}
