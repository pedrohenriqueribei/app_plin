<?php

namespace App\Http\Controllers;

use App\Enums\TipoIgreja;
use App\Models\Igreja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Enum;

class IgrejaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $igrejas = Igreja::all();

        return view('admin.igreja.index', ['igrejas' => $igrejas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.igreja.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validação
        $request->validate($this->regras(), $this->feedback());

        // Pega todos os dados do formulário
        $dados = $request->all();

        // Verifica e armazena a foto
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('images_igreja', 'public');
            $dados['logo'] = $path; // adiciona ao array
        }

        //salva
        $igreja =  Igreja::create($dados);

        //se houver endereço no request
        if($request->has('endereco')) {
            $igreja->endereco()->create($request->input('endereco'));
        }

        return redirect()->route('admin.igreja.index')->with('success', "$igreja->nome cadastrada com sucesso!!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Igreja $igreja)
    {
        //
        return view('admin.igreja.show', ['igreja' => $igreja]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Igreja $igreja)
    {
        //
        return view('admin.igreja.edit', ['igreja' => $igreja]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Igreja $igreja)
    {
        //validação
        $request->validate($this->regras($igreja), $this->feedback());

        // Pega todos os dados do formulário
        $dados = $request->except('cnpj');

        // Verifica e atualiza a foto, se houver uma nova
        if ($request->hasFile('logo')) {
            // Remove a foto antiga, se existir
            if ($igreja->foto && Storage::disk('public')->exists($igreja->logo)) {
                Storage::disk('public')->delete($igreja->logo);
            }

            // Armazena a nova foto
            $path = $request->file('logo')->store('images_igreja', 'public');
            $dados['logo'] = $path;
        }

        //atualiza dados
        $igreja->update([
            'nome' => $dados['nome'],
            //'cnpj' => $dados['cnpj'],  não atualiza CNPJ
            'telefone' => $dados['telefone'],
            'razao_social' => $dados['razao_social'],
            'tipo'=> $dados['tipo'],
            'ativo'=> $dados['ativo'],
            'logo'=> $dados['logo'] ?? $igreja->logo,
        ]);

        //atualiza ou cria o endereço relacionado com pai
        if($request->has('endereco')) {
            if($igreja->endereco) {
                $igreja->endereco()->update($dados['endereco']);
            } else {
                $igreja->endereco()->create($dados['endereco']);
            }
        }

        return redirect()->route('admin.igreja.index')->with('success', "$igreja->nome atualizada com sucesso!!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Igreja $igreja)
    {
        // Verifica se há uma logo associada e remove do storage
        if ($igreja->logo && Storage::disk('public')->exists($igreja->logo)) {
            Storage::disk('public')->delete($igreja->logo);
        }

        // Exclui a criança do banco de dados
        $igreja->delete();

        // Redireciona com uma mensagem de sucesso
        return redirect()->route('admin.igreja.index')->with('adv', 'Igreja removida com sucesso!');
    }

    /**
     * regras de validação
     */
    public function regras($igreja = null) {
        $regras = [
            'nome'          => 'required|string|max:255',
            'logo'          => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:5120',
                'dimensions:min_width=100,min_height=100'
            ],
            'cnpj'          => 'required|string|size:18|unique:igrejas,cnpj',
            'telefone'      => 'required|string|max:15',
            'tipo'          => ['required', new Enum(TipoIgreja::class)],
            'ativo'         => 'required|boolean',
            'razao_social'  => 'required|string|max:255|regex:/^(?!.* {2,})(?!.*[.,\-()]$)[A-Za-zÀ-ÿ0-9\s\.\,\-\(\)]+$/',

            'endereco.cep'         => 'required|string|size:10',
            'endereco.logradouro'  => 'required|string|max:255',
            'endereco.numero'      => 'required|string|max:20',
            'endereco.complemento' => 'nullable|string|max:255',
            'endereco.bairro'      => 'required|string|max:255',
            'endereco.cidade'      => 'required|string|max:255',
            'endereco.estado'      => 'required|string|max:2',
            'endereco.pais'        => 'required|string|max:255',
        ];

        // Se for update, ignorar o CNPJ único da própria igreja
        if ($igreja) {
            $regras['cnpj'] = 'required|string|size:18|unique:igrejas,cnpj,' . $igreja->id;
        }

        return $regras;
    }

    /**
     * Mensagens de feedback das validações dos campos
     */
    public function feedback() {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'nome.string' => 'O nome deve ser um texto.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',

            'logo.image' => 'O logo deve ser uma imagem.',
            'logo.mimes' => 'O logo deve ser um arquivo do tipo: jpeg, png, jpg ou gif.',
            'logo.max' => 'O logo não pode ter mais que 2MB.',

            'cnpj.required' => 'O CNPJ é obrigatório.',
            'cnpj.string' => 'O CNPJ deve ser um texto.',
            'cnpj.size' => 'O CNPJ deve ter exatamente 18 caracteres.',
            'cnpj.unique' => 'Este CNPJ já está cadastrado.',

            'razao_social.required' => 'A razão social é obrigatória.',
            'razao_social.string'   => 'A razão social deve ser um texto válido.',
            'razao_social.max'      => 'A razão social não pode ter mais de 255 caracteres.',
            'razao_social.regex'    => 'A razão social contém caracteres inválidos ou formatação incorreta. Evite espaços duplos ou caracteres especiais não permitidos.',

            'telefone.required' => 'O telefone é obrigatório.',
            'telefone.string' => 'O telefone deve ser um texto.',
            'telefone.max' => 'O telefone não pode ter mais de 15 caracteres.',

            'tipo.required' => 'O tipo é obrigatório.',
            'tipo.enum' => 'O tipo selecionado é inválido.',

            'ativo.required' => 'O campo Ativo é obrigatório.',
            'ativo.boolean' => 'O campo Ativo deve ser verdadeiro (1) ou falso (0).',

            'endereco.cep.required' => 'O CEP é obrigatório.',
            'endereco.cep.size' => 'O CEP deve ter exatamente 9 caracteres.',

            'endereco.logradouro.required' => 'O logradouro é obrigatório.',
            'endereco.logradouro.max' => 'O logradouro não pode ter mais de 255 caracteres.',

            'endereco.numero.required' => 'O número é obrigatório.',
            'endereco.numero.max' => 'O número não pode ter mais de 20 caracteres.',

            'endereco.complemento.max' => 'O complemento não pode ter mais de 255 caracteres.',

            'endereco.bairro.required' => 'O bairro é obrigatório.',
            'endereco.bairro.max' => 'O bairro não pode ter mais de 255 caracteres.',

            'endereco.cidade.required' => 'A cidade é obrigatória.',
            'endereco.cidade.max' => 'A cidade não pode ter mais de 255 caracteres.',

            'endereco.estado.required' => 'O estado é obrigatório.',
            'endereco.estado.max' => 'O estado deve ter no máximo 2 letras.',

            'endereco.pais.required' => 'O país é obrigatório.',
            'endereco.pais.max' => 'O país não pode ter mais de 255 caracteres.',
        ];

        
    }

}
