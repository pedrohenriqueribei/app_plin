<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\Sexo;

class CriancaUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $dataLimite = Carbon::now()->subYears(13)->format('Y-m-d');

        return [
            'nome' => ['nullable'],

            'data_nasc' => [
                'required',
                'date',
                'after:' . $dataLimite,
                'before:today'
            ],

            'sexo' => ['required', new Enum(Sexo::class)],
            'membro' => ['nullable', 'boolean'],
            'alergias' => ['nullable', 'string', 'max:500'],
            'restricao_alimentar' => ['nullable', 'string', 'max:500'],
            'pne' => ['required', 'boolean'],
            'medicamentos' => ['nullable', 'string', 'max:500'],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:10240',
                'dimensions:min_width=100,min_height=100'
            ],

            'autoriza_imagem' => ['nullable', 'boolean'],
            'termo_responsabilidade' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo é obrigatório.',
            'nome.regex' => 'Não coloque abreviações. Informe o nome completo da Criança',
            'nome.unique' => 'Já existe uma criança cadastrada com este nome',
            'nome.min' => 'Informe o nome completo.',
            'max' => 'Até :max caracteres são permitidos.',

            'data_nasc.after' => 'A criança deve ter no máximo 11 anos.',
            'data_nasc.before' => 'A data de nascimento deve ser anterior à data atual.',

            'foto.image' => 'O arquivo deve ser uma imagem.',
            'foto.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg,  gif ou webp',
            'foto.max' => 'A imagem deve ter no máximo 10MB.',
            'foto.required' => 'Foto é necessária para identificação',

            'sexo.required' => 'O campo sexo é obrigatório.',
            'sexo.enum' => 'O sexo selecionado é inválido.',

            'termo_responsabilidade.required' => 'O termo de responsabilidade deve ser marcado para utilizar a plataforma'
        ];
    }
}