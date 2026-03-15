<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCivil;
use App\Models\Coordenador;
use App\Models\Igreja;
use App\Services\ImagemService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class CoordenadorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //selecionar todos coordenadores do banco
        $coordenadores = Coordenador::join('igrejas', 'coordenadores.igreja_id', '=', 'igrejas.id')
            ->orderBy('igrejas.nome')
            ->orderBy('coordenadores.nome')
            ->select('coordenadores.*') // Seleciona todas as colunas da tabela de pastores
            ->get();

        //direcionar para view index
        return view('admin.coordenador.index', ['coordenadores' => $coordenadores]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //lista de igrejas
        $igrejas = Igreja::orderBy('nome')->get();

        //redireciona
        return view('admin.coordenador.create', ['igrejas' => $igrejas]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validação
        $request->validate($this->regras(), $this->feedbacks() );

        //pega todos os dados do request
        $dados = $request->all();

        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            //adiciona foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_coordenadores'
            );
        }

        Coordenador::create($dados);

        return redirect()->route('admin.coordenador.index')->with('success', "Coordenador de ensino ".$dados['nome']." cadastrado(a) com sucesso!!");
    }

    /**
     * Display the specified resource.
     */
    public function show (Coordenador $coordenador)
    {
        //redirecionar
        return view('admin.coordenador.show', ['coordenador' => $coordenador]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coordenador $coordenador)
    {
        //lista de igrejas
        $igrejas = Igreja::orderBy('nome')->get();

        //redirecionar para a view
        return view('admin.coordenador.edit', ['coordenador' => $coordenador, 'igrejas' => $igrejas]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coordenador $coordenador)
    {
        //validação
        $request->validate($this->regras($coordenador), $this->feedbacks());

        // Pega todos os dados do formulário
        $dados = $request->except('cpf');

        // Verifica e armazena a nova foto (se enviada)
        if ($request->hasFile('foto')) {
            // Deleta a foto antiga, se existir
            ImagemService::delete($coordenador->foto);

            // Armazena a nova foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_coordenadores'
            );
        }

        //atualiza
        $coordenador->update($dados);

        //redireciona
        $genero = $coordenador->sexo == 'F' ? 'a' : 'o';

        return redirect()
            ->route('admin.coordenador.index')
            ->with('success', "Coordenador{$genero} de ensino {$coordenador->nome} atualizad{$genero} com sucesso!!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coordenador $coordenador)
    {
        //verifica se existe uma foto associada e remove do storage
        if($coordenador->foto && Storage::disk('public')->exists($coordenador)) {
            Storage::disk('public')->delete($coordenador->foto);
        }

        //soft
        $coordenador->delete();

        //redireciona
        return redirect()->route('admin.coordenador.index')->with('sucess', 'Coordenador removido com sucesso');
    }

    //regras de validação
    public function regras($coordenador = null)
    {
        $regras = [
            'nome'         => 'required|string|max:255',
            'foto' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:5120',
                'dimensions:min_width=100,min_height=100'
            ],
            'cpf'          => ['nullable', 'string', 'size:14', Rule::unique('coordenadores', 'cpf')],
            'telefone'     => 'required|string|max:15',
            'email'        => ['required', 'email', 'max:255', Rule::unique('coordenadores', 'email')],
            'funcao'       => ['nullable', 'string', 'max:20'],
            'dt_nasc'      => 'nullable|date|before:today',
            'estado_civil' => ['nullable', new Enum(EstadoCivil::class)],
            'dt_entrada'   => 'required|date',
            'dt_saida'     => 'nullable|date|after_or_equal:dt_entrada',
            'igreja_id'    => 'required|exists:igrejas,id',
            'password'     => 'required|string|min:8|confirmed', // 'confirmed' exige um campo 'password_confirmation'
        ];

        if (isset($coordenador)) {
            $regras['cpf'] = [
                'nullable', 'string', 'size:14',
                Rule::unique('coordenadores', 'cpf')->ignore($coordenador->id)
            ];

            $regras['email'] = [
                'required', 'email', 'max:255',
                Rule::unique('coordenadores', 'email')->ignore($coordenador->id)
            ];

            $regras['foto'] = [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:5120',
                'dimensions:min_width=100,min_height=100'
            ];

            $regras['password'] = 'nullable|string|min:8|confirmed'; // 'confirmed' exige um campo 'password_confirmation'
        }

        return $regras;
    }


    public function feedbacks()
    {
        return [
            'nome.required'          => 'O nome é obrigatório.',
            'nome.string'            => 'O nome deve ser um texto válido.',
            'nome.max'               => 'O nome não pode ter mais de 255 caracteres.',

            'foto.image'             => 'A foto deve ser uma imagem válida (jpeg, png, jpg, gif).',
            'foto.mimes'             => 'A foto deve ser do tipo: jpeg, png, jpg ou gif.',
            'foto.max'               => 'A foto não pode ter mais de 2MB.',
            'foto.required'          => 'Inclua uma foto',

            'cpf.required'           => 'O CPF é obrigatório.',
            'cpf.string'             => 'O CPF deve ser um texto.',
            'cpf.size'               => 'O CPF deve ter exatamente 14 caracteres.',
            'cpf.unique'             => 'Este CPF já está cadastrado.',

            'telefone.required'      => 'O telefone é obrigatório',
            'telefone.string'        => 'O telefone deve ser um texto válido.',
            'telefone.max'           => 'O telefone não pode ter mais de 20 caracteres.',

            'email.required'         => 'O email é obrigatório.',
            'email.email'            => 'Informe um email válido.',
            'email.max'              => 'O email não pode ter mais de 255 caracteres.',
            'email.unique'           => 'Este email já está cadastrado.',

            'funcao.max'             => 'O campo função de ter no máximo 20 caracteres',

            'dt_nasc.required'       => 'A data de nascimento é obrigatória.',
            'dt_nasc.date'           => 'Informe uma data de nascimento válida.',
            'dt_nasc.before'         => 'A data de nascimento deve ser anterior a hoje.',

            'estado_civil.required'  => 'O estado civil é obrigatório.',
            'estado_civil.in'        => 'Selecione um estado civil válido.',

            'dt_entrada.required'    => 'A data de entrada é obrigatória.',
            'dt_entrada.date'        => 'Informe uma data de entrada válida.',

            'dt_saida.date'          => 'Informe uma data de saída válida.',
            'dt_saida.after_or_equal'=> 'A data de saída não pode ser anterior à data de entrada.',

            'password.required'      => 'A senha é obrigatório',
            'password.min'           => 'A senha deve ter no mínimo 8 caracteres',
            'password.confirmed'     => 'As senhas devem ser iguais',

            'igreja_id.exists'       => 'A Igreja selecionada é inválida.',
            'igreja_id.required'     => 'É necessário informar uma igreja',
        ];
    }
}
