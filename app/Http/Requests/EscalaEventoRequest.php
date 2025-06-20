<?php

namespace App\Http\Requests;

use App\Enums\StatusEscala;
use App\Models\EscalaEvento;
use App\Models\Professor;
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
        return [
            'evento_id' => 'required|exists:eventos,id',
            'classe_id' => 'required|exists:classe_alunos,id',
            'professor_id' => 'required|exists:professores,id',
            'igreja_id' => 'required|exists:igrejas,id',
            'dt_escala' => 'required|date'
        ];
    }

    //mensagens
    public function messages(): array
    {
        return [
            'evento_id.required' => 'O evento é obrigatório.',
            'classe_id.required' => 'A classe é obrigatória.',
            'professor_id.required' => 'O professor é obrigatório.',
            'evento_id.exists' => 'O evento selecionado não é válido.',
            'classe_id.exists' => 'A classe selecionada não é válida.',
            'professor_id.exists' => 'O professor selecionado não é válido.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            // Pega o status enviado no request
            $status = $this->input('status');

            // Se o status for "negativo", pula a validação
            if ($status !== null && StatusEscala::isNegativo($status)) {
                return;
            }
            
            $eventoId = $this->input('evento_id');
            $classeId = $this->input('classe_id');
            $professorId = $this->input('professor_id');
            $escalaEventoId = $this->route('escala_evento')?->id;

            $jaExiste = EscalaEvento::where('evento_id', $eventoId)
                ->where('classe_id', $classeId)
                ->when($escalaEventoId, fn($query) => $query->where('id', '!=', $escalaEventoId))
                ->exists();

            if ($jaExiste) {
                $validator->errors()->add('classe_id', 'Já existe um professor escalado para esta classe neste evento.');
            }

            // Validar se o professor pertence à classe
            if ($classeId && $professorId) {
                $professor = Professor::with('classeAlunos')->find($professorId);

                if (!$professor || !optional($professor->classeAlunos)->contains($classeId)) {
                    $validator->errors()->add('professor_id', 'O professor selecionado não pertence à classe escolhida.');
                }
            }
        });
    }
}
