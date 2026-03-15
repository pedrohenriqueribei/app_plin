<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCivil;
use App\Models\ClasseAluno;
use App\Models\Igreja;
use App\Models\Pai;
use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class ProfessorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar professores do banco
        $professores = Professor::all();

        //redireciona para
        return view('admin.professor.index', ['professores' => $professores]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $igrejas = Igreja::all();

        /**tem que passar as classes de alunos da qual foi selecionado a igreja
         * ou seja, apenas as classas da igreja selecionada
         */

        //direciona para a view
        return view('admin.professor.create', ['igrejas' => $igrejas]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        //validação
        $request->validate($this->regras(), $this->mensagens() );

        //pega todos os dados do request
        $dados = $request->all();
        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos_professores', 'public');
            $dados['foto'] = $path; // adiciona ao array
        }

        Professor::create($dados);

        return redirect()->route('admin.professor.index');
    }

    public function classesPorIgreja($igrejaId)
    {
        $classes = ClasseAluno::where('igreja_id', $igrejaId)->get();

        return response()->json($classes);
    }

    /**
     * Display the specified resource.
     */
    public function show(Professor $professor)
    {
        //direicona para a view
        return view('admin.professor.show', ['professor' => $professor]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Professor $professor)
    {
        //igrejas
        $igrejas = Igreja::all();

        return view('admin.professor.edit', ['professor' => $professor, 'igrejas' => $igrejas]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Professor $professor)
    {
        //validação
        $request->validate($this->regras($professor), $this->mensagens());

        // Pega todos os dados do formulário
        $dados = $request->all();
        $dados = $request->except('cpf');

        // Verifica e armazena a nova foto (se enviada)
        if ($request->hasFile('foto')) {
            // Deleta a foto antiga, se existir
            if ($professor->foto && Storage::disk('public')->exists($professor->foto)) {
                Storage::disk('public')->delete($professor->foto);
            }

            // Armazena a nova foto
            $path = $request->file('foto')->store('fotos_professores', 'public');
            $dados['foto'] = $path;
        }

        $professor->update($dados);

        //redireciona
        return redirect()->route('admin.professor.show', ['professor' => $professor]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Professor $professor)
    {
        //verifica se existe uma foto associada e remove do storage
        if($professor->foto && Storage::disk('public')->exists($professor)) {
            Storage::disk('public')->delete($professor->foto);
        }

        //excluir o professor
        $professor->delete();

        //redirecionar
        return redirect()->route('admin.professor.index')->with('sucess', 'Professor removido com sucesso');
    }

    //regras de validação
    public function regras($professor = null)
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
            'cpf'          => ['nullable', 'string', 'size:14', Rule::unique('professores', 'cpf')],
            'telefone'     => 'required|string|max:15',
            'email'        => ['required', 'email', 'max:255', Rule::unique('professores', 'email')],
            'dt_nasc'      => 'nullable|date|before:today',
            'estado_civil' => ['nullable', new Enum(EstadoCivil::class)],
            'dt_entrada'   => 'required|date',
            'dt_saida'     => 'nullable|date|after_or_equal:dt_entrada',
            'igreja_id'    => ['required', 'exists:igrejas,id'],
            'password'              => 'required|string|min:8|confirmed', // Mínimo de 8 caracteres e confirmação do campo password_confirmation
            'password_confirmation' => 'required|string|min:8',
        ];

        if (isset($professor)) {
            $regras['cpf'] = [
                'nullable', 'string', 'size:14',
                Rule::unique('professores', 'cpf')->ignore($professor->id)
            ];

            $regras['email'] = [
                'required', 'email', 'max:255',
                Rule::unique('professores', 'email')->ignore($professor->id)
            ];
            $regras['password'] = [
                'nullable', 'string', 'min:8', 'confirmed',
                Rule::unique('professores', 'password')->ignore($professor->id)
            ];
            $regras['password_confirmation'] = [
                'nullable', 'string', 'min:8'
            ];
        }

        return $regras;
    }


    public function mensagens()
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

            'igreja_id.required'     => 'Igreja é obrigatório',
            'igreja_id.integer'      => 'É preciso ser inteiro',
            'igreja_id.min'          => 'Igreja selecionada precisa ser positivo',
        ];
    }


}
