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
            'hr_fim' => [
                'required',
                'date_format:H:i',
                Rule::when($this->input('dt_fim') === $this->input('dt_inicio'), ['after:hr_inicio']),
            ],
            'banner' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:10240',
                'dimensions:min_width=100,min_height=100'
            ],
            'taxa_inscricao' => 'required|numeric|min:0|max:999999.99',
            'dt_inicio_inscricoes' => [
                'nullable',
                'date',
                'before:dt_inicio', // deve ser antes do início do evento
            ],
            'dt_limite_inscricoes' => [
                'nullable',
                'date',
                'after_or_equal:dt_inicio_inscricoes', // não pode ser menor que o início das inscrições
                'before_or_equal:dt_inicio', // até o dia do evento
            ],
            'checkin_somente_inscritos' => 'boolean',
            'parcelamento' => ['required', 'integer', 'min:0', 'max:12'],
            'idade_min'    => ['nullable', 'integer', 'min:0', 'max:11'],
            'idade_max'    => ['nullable', 'integer', 'gte:idade_min', 'max:12'],
            'local'        => ['nullable', 'string', 'max:100'],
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
            'banner.max' => 'A imagem do banner não pode ultrapassar 10MB.',
            'igreja_id.exists' => 'A igreja selecionada é inválida.',
            'taxa_inscricao.numeric' => 'A taxa de inscrição deve ser um número válido.',
            'taxa_inscricao.min' => 'A taxa de inscrição não pode ser negativa.',
            'taxa_inscricao.max' => 'A taxa de inscrição excede o valor máximo permitido.',

            'dt_inicio_inscricoes.date' => 'A data de início das inscrições deve ser uma data válida.',
            'dt_inicio_inscricoes.before' => 'A data de início das inscrições deve ser anterior à data do evento.',

            'dt_limite_inscricoes.date' => 'A data limite das inscrições deve ser uma data válida.',
            'dt_limite_inscricoes.after_or_equal' => 'A data limite das inscrições não pode ser anterior à data de início das inscrições.',
            'dt_limite_inscricoes.before_or_equal' => 'A data limite das inscrições deve ser no máximo até o dia do evento.',

            'checkin_somente_inscritos.boolean' => 'O campo de check-in somente para inscritos deve ser verdadeiro ou falso.',
            
            'parcelamento.integer' => 'O parcelamento deve ser um número inteiro.',
            'parcelamento.min'     => 'O parcelamento deve ter pelo menos 1 parcela.',
            'parcelamento.max'     => 'O parcelamento não pode ser maior que 12 vezes',
            
            'idade_min.integer'    => 'A idade mínima deve ser um número inteiro.',
            'idade_min.min'        => 'A idade mínima não pode ser negativa.',
            'idade_min.max'        => 'A idade mínima não pode ser maior que 12 anos.',
            
            'idade_max.integer'    => 'A idade máxima deve ser um número inteiro.',
            'idade_max.gte'        => 'A idade máxima deve ser maior ou igual à idade mínima.',
            'idade_max.max'        => 'A idade máxima não pode ultrapassar 12 anos.',
            
            'local.string'         => 'O local deve ser um texto válido.',
            'local.max'            => 'O local não pode ultrapassar 100 caracteres.',

        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'hr_inicio' => substr($this->hr_inicio, 0, 5),
            'hr_fim' => substr($this->hr_fim, 0, 5),
            'taxa_inscricao' => $this->taxa_inscricao
                ? str_replace(['.', ','], ['', '.'], $this->taxa_inscricao)
                : null,
        ]);
    }
}
