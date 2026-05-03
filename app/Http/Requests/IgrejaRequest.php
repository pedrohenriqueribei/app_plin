<?php

namespace App\Http\Requests;

use App\Enums\TipoIgreja;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class IgrejaRequest extends FormRequest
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
        
        //validações
        // Recupera a igreja (se for update)
        $igreja = $this->route('igreja');

        return [
            'nome' => 'required|string|max:255',

            'logo' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:10240',
                'dimensions:min_width=100,min_height=100'
            ],

            'cnpj' => [
                'required',
                'string',
                'size:18',
                'unique:igrejas,cnpj,' . ($igreja->id ?? 'NULL')
            ],

            'telefone' => 'required|string|max:15',

            'tipo' => ['required', new Enum(TipoIgreja::class)],

            'ativo' => 'required|boolean',

            'razao_social' => [
                'required',
                'string',
                'max:255',
                'regex:/^(?!.* {2,})(?!.*[.,\-()]$)[A-Za-zÀ-ÿ0-9\s\.\,\-\(\)]+$/'
            ],

            'endereco.cep' => 'required|string|size:10',
            'endereco.logradouro' => 'required|string|max:255',
            'endereco.numero' => 'required|string|max:200',
            'endereco.complemento' => 'nullable|string|max:255',
            'endereco.bairro' => 'required|string|max:255',
            'endereco.cidade' => 'required|string|max:255',
            'endereco.estado' => 'required|string|max:2',
            'endereco.pais' => 'nullable|string|max:255',
        ];
    }




    /**
     * Mensagens de validação
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'nome.string' => 'O nome deve ser um texto.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',

            'logo.image' => 'O logo deve ser uma imagem.',
            'logo.mimes' => 'O logo deve ser um arquivo do tipo: jpeg, png, jpg ou gif.',
            'logo.max' => 'O logo não pode ter mais que 10MB.',

            'cnpj.required' => 'O CNPJ é obrigatório.',
            'cnpj.string' => 'O CNPJ deve ser um texto.',
            'cnpj.size' => 'O CNPJ deve ter exatamente 18 caracteres.',
            'cnpj.unique' => 'Este CNPJ já está cadastrado.',

            'razao_social.required' => 'A razão social é obrigatória.',
            'razao_social.string' => 'A razão social deve ser um texto válido.',
            'razao_social.max' => 'A razão social não pode ter mais de 255 caracteres.',
            'razao_social.regex' => 'A razão social contém caracteres inválidos ou formatação incorreta.',

            'telefone.required' => 'O telefone é obrigatório.',
            'telefone.string' => 'O telefone deve ser um texto.',
            'telefone.max' => 'O telefone não pode ter mais de 15 caracteres.',

            'tipo.required' => 'O tipo é obrigatório.',
            'tipo.enum' => 'O tipo selecionado é inválido.',

            'ativo.required' => 'O campo Ativo é obrigatório.',
            'ativo.boolean' => 'O campo Ativo deve ser verdadeiro (1) ou falso (0).',

            'endereco.cep.required' => 'O CEP é obrigatório.',
            'endereco.cep.size' => 'O CEP deve ter até 10 caracteres.',
            'endereco.numero.size'=> 'O campo número deve ter até 200 caracteres',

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
