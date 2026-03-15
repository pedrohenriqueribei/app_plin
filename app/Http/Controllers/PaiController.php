<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCivil;
use App\Models\Pai;
use App\Services\ImagemService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar pais do banco
        $pais = Pai::all();

        return view('admin.pai.index', ['pais' => $pais]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validação
        $request->validate($this->regras(false), $this->feedbacks());

        // Pega todos os dados do formulário
        $pai = new Pai($request->all());

        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_pais'
            );
        }

        $pai->save();

        //Se houver dados de endereço no request para cadastrar
        if($request->has('endereco')) {
            $pai->endereco()->create($request->input('endereco'));
        }

        return redirect()->route('admin.pai.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pai $pai)
    {
        //buscar os filhos 
        $filhos = $pai->filhos;

        //direcionar para a view de visualização
        return view('admin.pai.show', ['pai' => $pai, 'filhos' => $filhos]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pai $pai)
    {
        //direcionar para view de edição
        return view('admin.pai.edit', ['pai' => $pai]);
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pai $pai)
    {
        // Validação
        $request->validate($this->regras(true, $pai), $this->feedbacks());

        // Pega todos os dados do formulário
        $dados = $request->except('cpf');

        // Verifica e atualiza a foto, se houver uma nova
        if ($request->hasFile('foto')) {
            // Remove a foto antiga, se existir
            ImagemService::delete($pai->foto);
            

            // Armazena a nova foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_pais'
            );
        }

        // Atualiza os dados
        $pai->update([
            'nome' => $dados['nome'],
            //'cpf' => $dados['cpf'],  não atualiza CPF
            'telefone' => $dados['telefone'],
            'email' => $dados['email'],
            'data_nasc' => $dados['data_nasc'],
            'estado_civil' => $dados['estado_civil'],
            'membro' => $dados['membro'],
            'batizado' => $dados['batizado'],
            'obreiro' => $dados['obreiro'],
            'lider' => $dados['lider'],
            'membro_at' => $dados['membro_at'],
            'foto' => $dados['foto'] ?? $pai->foto,
        ]);

        //atualiza ou cria o endereço relacionado com pai
        if($request->has('endereco')) {
            if($pai->endereco) {
                $pai->endereco()->update($dados['endereco']);
            } else {
                $pai->endereco()->create($dados['endereco']);
            }
        }

        return redirect()->route('admin.pai.show', ['pai' => $pai])->with('sucess', 'Cadastro atualizado com sucesso!!');
    }
        

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pai $pai)
    {
        // Verifica se há uma foto associada e remove do storage
        if ($pai->foto && Storage::disk('public')->exists($pai->foto)) {
            Storage::disk('public')->delete($pai->foto);
        }

        // Exclui a criança do banco de dados
        $pai->delete();

        // Redireciona com uma mensagem de sucesso
        return redirect()->route('admin.pai.index')->with('success', 'Criança removida com sucesso!');
    }


    //validação
    public function regras($isUpdate = false, $pai = null) {
        $regras = [
            'nome' => ['required', 'string', 'min:3', 'max:100'],
            'telefone' => ['required', 'string', 'regex:/^\(\d{2}\)\s\d{5}-\d{4}$/'],
            'email' => ['required', 'email', 'max:100'],
            'data_nasc' => ['required', 'date', 'before:today'],
            'estado_civil' => ['required', new Enum(EstadoCivil::class)],
            'membro' => ['nullable', 'boolean'],
            'batizado' => ['nullable', 'boolean'],
            'obreiro' => ['nullable', 'boolean'],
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
            $regras['cpf'] = 'nullable|string|size:14|unique:pais,cpf'; // Considerando máscara 999.999.999-99
            $regras['foto'] = [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:5120',
                'dimensions:min_width=100,min_height=100'
            ];
            $regras['password'] = 'required|string|min:8|confirmed'; // 'confirmed' exige um campo 'password_confirmation'
        } else {
            $regras['cpf'] = ['nullable', 'string', 'size:14', Rule::unique('pais', 'cpf')->ignore($pai->id)]; // Ignora o próprio CPF na validação de unicidade
            $regras['foto'] = [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:5120',
                'dimensions:min_width=100,min_height=100'
            ];
            $regras['password'] = ['nullable', 'string', 'min:8', 'confirmed'];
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
            'data_nasc.required' => 'A data de Nascimento é necessária',
            'data_nasc.date' => 'Data de nascimento inválida.',
            'data_nasc.before' => 'A data de nascimento deve ser anterior a hoje.',
            'estado_civil.in' => 'Selecione um estado civil válido.',
            'membro.boolean' => 'Valor inválido para campo "Membro".',
            'batizado.boolean' => 'Valor inválido para campo "batizado".',
            'obreiro.boolean' => 'Valor inválido para campo "obreiro".',
            'lider.boolean' => 'Valor inválido para campo "Líder".',

            'estado_civil.required' => 'O campo Estado Civil é obrigatório.',
            'estado_civil.enum'     => 'O Estado Civil selecionado é inválido.',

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
