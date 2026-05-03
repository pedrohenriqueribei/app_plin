<?php

namespace App\Http\Requests;

use App\Enums\EstadoCivil;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class MaeUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normaliza checkboxes.
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'membro' => $this->boolean('membro'),
            'batizada' => $this->boolean('batizada'),
            'obreira' => $this->boolean('obreira'),
            'lider' => $this->boolean('lider'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $mae = $this->route('mae');

        return [
            
            // Dados pessoais
            'nome' => ['required', 'string', 'min:3', 'max:100'],

            'cpf' => [
                'nullable',
                'string',
                'size:14',
                Rule::unique('maes', 'cpf')->ignore($mae->id),
            ],

            'telefone' => ['required', 'string', 'regex:/^\(\d{2}\)\s\d{5}-\d{4}$/'],
            'email' => ['required', 'email', 'max:100'],
            'data_nasc' => ['required', 'date', 'before:today'],
            'estado_civil' => ['nullable', new Enum(EstadoCivil::class)],

            // Flags ministeriais
            'membro' => ['nullable', 'boolean'],
            'batizada' => ['nullable', 'boolean'],
            'obreira' => ['nullable', 'boolean'],
            'lider' => ['nullable', 'boolean'],
            'membro_at' => ['nullable', 'date', 'after_or_equal:data_nasc', 'before_or_equal:today'],

            // Segurança
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],

            // Foto
            'foto' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:10240',
                'dimensions:min_width=100,min_height=100'
            ],

            // Endereço
            'endereco.cep' => ['required', 'size:10'],
            'endereco.logradouro' => ['required', 'string', 'max:255'],
            'endereco.numero' => ['required', 'string', 'max:200'],
            'endereco.bairro' => ['required', 'string', 'max:100'],
            'endereco.cidade' => ['required', 'string', 'max:100'],
            'endereco.estado' => ['required', 'string', 'size:2'],
            'endereco.pais' => ['required', 'string', 'max:100'],
            'endereco.complemento' => ['nullable', 'string', 'max:255'],
        
        ];
    }

    /**
     * Mensagens personalizadas.
     */
    public function messages(): array
    {
        return [

            'required' => 'Este campo é obrigatório.',
            'min' => 'Valor mínimo de :min não atingido.',
            'max' => 'Até :max caracteres são permitidos.',

            'email.email' => 'Informe um e-mail válido.',

            'cpf.size' => 'O CPF deve conter 14 caracteres (com pontuação).',
            'cpf.unique' => 'Este CPF já está cadastrado.',

            'telefone.regex' => 'O formato do telefone deve ser (99) 99999-9999.',

            'data_nasc.date' => 'Data de nascimento inválida.',
            'data_nasc.before' => 'A data de nascimento deve ser anterior a hoje.',

            'estado_civil.required' => 'O campo Estado Civil é obrigatório.',
            'estado_civil.enum' => 'O Estado Civil selecionado é inválido.',

            'membro.boolean' => 'Valor inválido para campo "Membro".',
            'batizada.boolean' => 'Valor inválido para campo "Batizada".',
            'obreira.boolean' => 'Valor inválido para campo "Obreira".',
            'lider.boolean' => 'Valor inválido para campo "Líder".',

            'membro_at.date' => 'Informe uma data válida.',
            'membro_at.after_or_equal' => 'A data de entrada como membro deve ser posterior à data de nascimento.',
            'membro_at.before_or_equal' => 'A data de entrada como membro não pode ser futura.',

            'foto.image' => 'O arquivo deve ser uma imagem.',
            'foto.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg ou gif.',
            'foto.max' => 'A imagem deve ter no máximo 10MB.',

            'password.min' => 'A senha deve ter no mínimo 8 caracteres.',
            'password.confirmed' => 'As senhas devem ser iguais.',

            'endereco.cep.required' => 'O CEP é obrigatório.',
            'endereco.cep.size' => 'O CEP deve ter 10 caracteres.',
            'endereco.numero.size'=> 'O campo número deve ter até 200 caracteres',

            'endereco.logradouro.required' => 'O logradouro é obrigatório.',
            'endereco.numero.required' => 'O número do endereço é obrigatório.',
            'endereco.bairro.required' => 'O bairro é obrigatório.',
            'endereco.cidade.required' => 'A cidade é obrigatória.',
            'endereco.estado.required' => 'O estado é obrigatório.',
            'endereco.estado.size' => 'O estado deve ter 2 caracteres (ex: DF).',
            'endereco.pais.required' => 'O país é obrigatório.',
        ];
    }
}
