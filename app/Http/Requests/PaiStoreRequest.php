<?php

namespace App\Http\Requests;

use App\Enums\EstadoCivil;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class PaiStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //regras
            'nome' => ['required', 'string', 'min:3', 'max:100'],
            'telefone' => ['required', 'string', 'regex:/^\(\d{2}\)\s\d{5}-\d{4}$/'],
            'email' => ['required', 'email', 'max:100', 'unique:pais,email'],
            'data_nasc' => ['required', 'date', 'before:today'],
            'estado_civil' => ['nullable', new Enum(EstadoCivil::class)],
            'membro' => ['nullable', 'boolean'],
            'batizado' => ['nullable', 'boolean'],
            'obreiro' => ['nullable', 'boolean'],
            'lider' => ['nullable', 'boolean'],
            'membro_at' => ['nullable', 'date', 'after_or_equal:data_nasc', 'before_or_equal:today'],
            'cpf' => 'nullable|string|size:14|unique:pais,cpf', // Considerando máscara 999.999.999-99
            'foto' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:10240',
                'dimensions:min_width=100,min_height=100'
            ],
            'password' => 'required|string|min:8|confirmed', // 'confirmed' exige um campo 'password_confirmation'
            
            'endereco.cep' => 'required|size:10',
            'endereco.logradouro' => 'required|string|max:255',
            'endereco.numero' => 'required|string|max:200',
            'endereco.bairro' => 'required|string|max:100',
            'endereco.cidade' => 'required|string|max:100',
            'endereco.estado' => 'required|string|size:2',
            'endereco.pais' => 'required|string|max:100',
            'endereco.complemento' => 'nullable|string|max:255',
        ];
    }


    //mensagens de validação
    public function messages() {
        return [
            'required' => 'Este campo é obrigatório.',
            'min' => 'Valor mínimo não atingido.',
            'max' => 'Até :max caracteres são permitidos.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está em uso.',
            'email.required' => 'O e-mail é obrigatório.',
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

            
            'estado_civil.enum'     => 'O Estado Civil selecionado é inválido.',

            'membro_at.date' => 'Informe uma data válida.',
            'membro_at.after_or_equal' => 'A data de entrada como membro deve ser posterior à data de nascimento.',
            'membro_at.before_or_equal' => 'A data de entrada como membro não pode ser futura.',
            'membro_at.required_if' => 'Informe a data de entrada como membro.',

            'foto.image' => 'O arquivo deve ser uma imagem.',
            'foto.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg ou gif.',
            'foto.max' => 'A imagem deve ter no máximo 10MB.',
            'foto.required' => 'Foto é necessária para identificação' ,

            'password.required' => 'A senha é obrigatório',
            'password.min' => 'A senha deve ter no mínimo 8 caracteres',
            'password.confirmed' => 'As senhas devem ser iguais',

            'endereco.cep.required' => 'O CEP é obrigatório.',
            'endereco.cep.size' => 'O CEP deve ter 10 caracteres.',
            'endereco.numero.size'=> 'O campo número deve ter até 200 caracteres',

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
