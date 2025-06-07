<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventoRequest extends FormRequest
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
            'nome' => [
            'required',
            'string',
            'max:200',
            Rule::unique('eventos')
                ->ignore($this->evento?->id) // Ignora o próprio evento ao editar
                ->where(function ($query) {
                    return $query->whereDate('dt_inicio', $this->dt_inicio);
                }),
            ],
            'descricao' => 'nullable|string',
            'tipo_evento' => 'required|string|max:50',
            'dt_inicio' => 'required|date',
            'dt_fim' => 'required|date|after_or_equal:dt_inicio',
            'hr_inicio' => 'required|date_format:H:i',
            'hr_fim' => 'required|date_format:H:i|after:hr_inicio',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'valor_inscricao' => 'nullable|numeric|min:0',
            
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome do evento é obrigatório.',
            'nome.unique'  => 'Este evento já foi criado para esta data',
            'tipo_evento.required' => 'O tipo do evento é obrigatório.',
            'dt_inicio.required' => 'A data de início é obrigatória.',
            'dt_fim.after_or_equal' => 'A data de término deve ser igual ou posterior à data de início.',
            'hr_fim.after' => 'A hora de término deve ser posterior à hora de início.',
            'banner.image' => 'O arquivo enviado deve ser uma imagem.',
            'banner.max' => 'A imagem do banner não pode ultrapassar 2MB.',
            'igreja_id.exists' => 'A igreja selecionada é inválida.',
            'valor_inscricao.min' => 'O valor da taxa de inscrição não pode ser negativo',
            
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'hr_inicio' => substr($this->hr_inicio, 0, 5),
            'hr_fim' => substr($this->hr_fim, 0, 5),
            'valor_inscricao' => $this->valor_inscricao
                ? str_replace(['.', ','], ['', '.'], $this->valor_inscricao)
                : null,
        ]);
    }
}
