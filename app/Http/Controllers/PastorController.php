<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCivil;
use App\Models\Igreja;
use App\Models\Pastor;
use App\Services\ImagemService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PastorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $pastores = Pastor::join('igrejas', 'pastores.igreja_id', '=', 'igrejas.id')
            ->orderBy('igrejas.nome')
            ->select('pastores.*') // Seleciona todas as colunas da tabela de pastores
            ->get();

        return view('admin.pastor.index', ['pastores' => $pastores]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //igrejas
        $igrejas = Igreja::all();

        return view('admin.pastor.create', ['igrejas' => $igrejas]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validação
        $request->validate($this->regras(), $this->feedbacks());

        //pega os dados do request
        $dados = $request->all();

        //Verifica e armazena a foto
        if($request->hasFile('foto')) {
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_pastores'
            );
        }

        //salva pastor
        Pastor::create($dados);

        //redireciona
        return redirect()->route('admin.pastor.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pastor $pastor)
    {
        //igrejas
        $igrejas = Igreja::all();

        return view('admin.pastor.show', ['pastor' => $pastor, 'igrejas' => $igrejas]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pastor $pastor)
    {
        $igrejas = Igreja::all(); // Busca todas as igrejas do banco de dados
        return view('admin.pastor.edit', ['pastor' => $pastor, 'igrejas' => $igrejas]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pastor $pastor)
    {
        //validação
        $request->validate($this->regras($pastor), $this->feedbacks());

        // Pega todos os dados do formulário
        $dados = $request->except('cpf');

        // Verifica e armazena a nova foto (se enviada)
        if ($request->hasFile('foto')) {
            // Deleta a foto antiga, se existir
            ImagemService::delete($pastor->foto);

            // Armazena a nova foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_pastores'
            );
        }

        //atualiza
        $pastor->update($dados);

        //redireciona
        return redirect()->route('admin.pastor.show', ['pastor' => $pastor]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pastor $pastor)
    {
        //verifica se existe uma foto associada e remove do storage
        if($pastor->foto && Storage::disk('public')->exists($pastor)) {
            Storage::disk('public')->delete($pastor->foto);
        }

        //excluir o pastor
        $pastor->delete();

        //redirecionar
        return redirect()->route('admin.pastor.index')->with('sucess', 'Pastor removido com sucesso');
    }

    //regras de validação
    public function regras($pastor = null)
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
            'cpf'          => ['nullable', 'string', 'size:14', Rule::unique('pastores', 'cpf')],
            'telefone'     => 'required|string|max:15',
            'email'        => ['required', 'email', 'max:255', Rule::unique('pastores', 'email')],
            'dt_nasc'      => 'required|date|before:today',
            'estado_civil' => ['required', new Enum(EstadoCivil::class)],
            'dt_entrada'   => 'required|date',
            'dt_saida'     => 'nullable|date|after_or_equal:dt_entrada',
            'igreja_id'    => 'required|exists:igrejas,id',
        ];

        if (isset($pastor)) {
            $regras['cpf'] = [
                'nullable', 'string', 'size:14',
                Rule::unique('pastores', 'cpf')->ignore($pastor->id)
            ];

            $regras['email'] = [
                'required', 'email', 'max:255',
                Rule::unique('pastores', 'email')->ignore($pastor->id)
            ];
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

            'dt_nasc.required'     => 'A data de nascimento é obrigatória.',
            'dt_nasc.date'         => 'Informe uma data de nascimento válida.',
            'dt_nasc.before'       => 'A data de nascimento deve ser anterior a hoje.',

            'estado_civil.required'  => 'O estado civil é obrigatório.',
            'estado_civil.in'        => 'Selecione um estado civil válido.',

            'dt_entrada.required'    => 'A data de entrada é obrigatória.',
            'dt_entrada.date'        => 'Informe uma data de entrada válida.',

            'dt_saida.date'          => 'Informe uma data de saída válida.',
            'dt_saida.after_or_equal'=> 'A data de saída não pode ser anterior à data de entrada.',

            'igreja_id.exists'       => 'A Igreja selecionada é inválida.',
            'igreja_id.required'     => 'É necessário informar uma igreja',
        ];
    }
}
