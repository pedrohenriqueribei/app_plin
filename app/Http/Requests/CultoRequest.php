<?php

namespace App\Http\Requests;

use App\Enums\DiaSemana;
use App\Models\Culto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class CultoRequest extends FormRequest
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
            'nome'          => [
                'required',
                'string',
                'max:200'
            ],
            'descricao'     => 'nullable|string',
            'dia_da_semana' => ['required','string', 'max:20', new Enum(DiaSemana::class)],
            'hr_inicio'     => 'required|date_format:H:i',
            'hr_fim'        => 'required|date_format:H:i|after:hr_inicio',
            'banner'        => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:10240',
                'dimensions:min_width=100,min_height=100'
            ],
            'igreja_id'     => 'required|exists:igrejas,id', 
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $existe = Culto::where('nome', $this->nome)
                ->where('dia_da_semana', $this->dia_da_semana)
                ->where('hr_inicio', $this->hr_inicio)
                ->when($this->culto, fn ($q) => $q->where('id', '!=', $this->culto->id)) // Ignora se for update
                ->exists();

            if ($existe) {
                $validator->errors()->add('nome', 'Já existe um culto com esse nome no mesmo dia e horário.');
            }
        });
    }

    //mensagens de validação
    public function messages(): array
    {
        return [
            'nome.required'         => 'O nome do culto é obrigatório.',
            'dia_da_semana.required'=> 'O dia da semana é obrigatório.',
            'dia_da_semana.in'      => 'O dia da semana deve ser um dos dias válidos.',
            'hr_inicio.required'    => 'A hora de início é obrigatória.',
            'hr_fim.after'          => 'A hora de término deve ser posterior à hora de início.',
            'banner.image'          => 'O banner deve ser uma imagem válida.',
            'igreja_id.exists'      => 'A igreja selecionada não é válida.',
            'igreja_id.required'    => 'Informar um igreja é obrigatório',
        ];
    }
}
