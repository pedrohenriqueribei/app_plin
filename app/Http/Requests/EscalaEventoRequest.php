<?php

namespace App\Http\Requests;

use App\Enums\StatusEscala;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class EscalaEventoRequest extends FormRequest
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
        $eventoId = $this->input('evento_id');
        $classeId = $this->input('classe_id');
        $professorId = $this->input('professor_id');
        $escalaEventoId = $this->route('escala_evento')?->id;

        return [
            //regras
            
            'classe_id' => 'required|exists:classe_alunos,id',
            'professor_id' => [
                'required',
                'exists:professores,id',
                Rule::unique('escala_eventos')
                    ->where(fn ($query) =>
                        $query->where('evento_id', $eventoId)
                              ->where('classe_id', $classeId)
                    )
                    ->ignore($escalaEventoId),
            ],
        ];
    }

    //mensagens
    public function messages(): array
    {
        return [
            'professor_id.unique' => 'Este professor já está escalado para este evento e classe.',
            'evento_id.required' => 'O evento é obrigatório.',
            'classe_id.required' => 'A classe é obrigatória.',
            'professor_id.required' => 'O professor é obrigatório.',
            'igreja_id.required' => 'A igreja é obrigatória.',
            'status.required' => 'O status é obrigatório.',
            'dt_escala.required' => 'A data da escala é obrigatória.',
            'dt_escala.date' => 'A data da escala deve ser válida.',
        ];
    }
}
