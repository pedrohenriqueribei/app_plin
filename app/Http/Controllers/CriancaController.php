<?php

namespace App\Http\Controllers;

use App\Enums\Sexo;
use App\Models\Crianca;
use App\Services\ImagemService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class CriancaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar do banco
        $criancas = Crianca::all();

        return view('admin.crianca.index', ['criancas' => $criancas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.crianca.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validação
        $request->validate($this->regras(false), $this->feedbacks());

        // Pega todos os dados do formulário
        $dados = $request->all();

        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_criancas'
            );
        }

        Crianca::create($dados); // agora inclui todos os dados, inclusive a foto

        return redirect()->route('admin.crianca.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Crianca $crianca)
    {
        //
        return view('admin.crianca.show', ['crianca' => $crianca]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Crianca $crianca)
    {
        return view('admin.crianca.edit', ['crianca' => $crianca]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Crianca $crianca)
    {
        // Validação
        $request->validate($this->regras(true), $this->feedbacks());

        // Pega todos os dados do formulário
        $dados = $request->except('nome');

        // Verifica e armazena a nova foto (se enviada)
        if ($request->hasFile('foto')) {
            // Deleta a foto antiga, se existir
            ImagemService::delete($crianca->foto);

            // Armazena a nova foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_criancas'
            );
        }

        // Atualiza os dados da criança
        $crianca->update($dados);

        return redirect()->back()->with('success', 'Dados atualizados com sucesso!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Crianca $crianca)
    {
        // Verifica se há uma foto associada e remove do storage
        if ($crianca->foto && Storage::disk('public')->exists($crianca->foto)) {
            Storage::disk('public')->delete($crianca->foto);
        }

        // Exclui a criança do banco de dados
        $crianca->delete();

        // Redireciona com uma mensagem de sucesso
        return redirect()->route('admin.crianca.index')->with('success', 'Criança removida com sucesso!');
    }

    //validação
    public function regras($isUpdate = false) {
        
        // calculo da data para máximo de 11 anos
        $dataLimite = Carbon::now()->subYears(12)->format('Y-m-d'); 

        $regras = [
            
            'data_nasc' => 'required|date|after:' . $dataLimite . '|before:today',
            'sexo' => ['required', new Enum(Sexo::class)],
            'membro' => 'nullable|boolean',
            'alergias' => 'nullable|string|max:500',
            'restricao_alimentar' => 'nullable|string|max:500',
            'pne' => 'required|boolean',
            'medicamentos' => 'nullable|string|max:500',
        ];

        // na criação, a foto é obrigatória
        if (!$isUpdate) {
            $regras['nome'] = ['required', 'string', 'min:10' , 'max:250', 'regex:/^(\p{L}+\s?){2,}$/u', Rule::unique('criancas' , 'nome')];
            $regras['foto'] = [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:5120',
                'dimensions:min_width=100,min_height=100'
            ];
        } else {
            $regras['nome'] = 'nullable';
            $regras['foto'] = [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:5120',
                'dimensions:min_width=100,min_height=100'
            ];
        }

        return $regras;
    }

    //mensagem de validação
    public function feedbacks() {
        return [
            'required' => 'Este campo é obrigatório.',
            'nome.regex' => 'Não coloque abreviações. Informe o nome completo da Criança',
            'nome.unique' => 'Já existe uma criança cadastrada com este nome',
            'min' => 'Informe o nome completo.',
            'max' => 'Até :max caracteres são permitidos.',
            
            'data_nasc.after' => 'A criança deve ter no máximo 11 anos.',
            'data_nasc.before' => 'A data de nascimento deve ser anterior à data atual.',
            
            'foto.image' => 'O arquivo deve ser uma imagem.',
            'foto.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg ou gif.',
            'foto.max' => 'A imagem deve ter no máximo 2MB.',
            'foto.required' => 'Foto é necessária para identificação',

            'sexo.required' => 'O campo sexo é obrigatório.',
            'sexo.enum'     => 'O sexo selecionado é inválido.',
        ];
    }
}
