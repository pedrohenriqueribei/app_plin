<?php

namespace App\Http\Requests;

use App\Enums\StatusEscala;
use App\Models\Culto;
use App\Models\Escala;
use App\Models\Professor;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EscalaRequest extends FormRequest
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
        $escalaId = $this->route('escala')?->id; // se estiver editando

        return [
            //regras
            'dt_escala' => ['required', 'date', 'date_format:Y-m-d'],
            'culto_id' => ['required', 'exists:cultos,id'],
            'classe_id' => ['required', 'exists:classe_alunos,id'],
            'status' => ['nullable', 'integer', 'in:' . implode(',', array_column(StatusEscala::cases(), 'value'))],
            'igreja_id' => ['required', 'exists:igrejas,id'],
            'professor_id' => [
                'required', 
                'exists:professores,id',
                Rule::unique('escalas')
                    ->where(function($query){
                        return $query->where('dt_escala', $this->dt_escala)
                                     ->where('culto_id', $this->culto_id)
                                     ->where('classe_id', $this->classe_id);
                    })
                    ->ignore($escalaId),
            ]
        ];
    }

    public function messages()
    {
        return [
            'dt_escala.required' => 'A data da escala é obrigatória.',
            'dt_escala.date' => 'A data da escala deve ser uma data válida.',
            'dt_escala.date_format' => 'A data deve estar no formato AAAA-MM-DD.',

            'culto_id.required' => 'Selecione um culto.',
            'culto_id.exists' => 'O culto selecionado não é válido.',

            'classe_id.required' => 'Selecione uma classe.',
            'classe_id.exists' => 'A classe selecionada não é válida.',

            'professor_id.required' => 'Selecione um professor.',
            'professor_id.exists' => 'O professor selecionado não é válido.',
            'professor_id.unique' => 'Este professor já está escalado para este culto, nesta classe e nesta data.',

            'igreja_id.exists' => 'Igreja é obrigatória.',

            'presente.boolean' => 'O valor de presença deve ser verdadeiro ou falso.',
        ];
    }

    //validar 
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Pega o status enviado no request
            $status = $this->input('status');

            if ($status !== null && StatusEscala::isNegativo($status)) {
                return;
            }
            
            $dt_escala = $this->input('dt_escala');
            $cultoId = $this->input('culto_id');
            $classeId = $this->input('classe_id');
            $professorId = $this->input('professor_id');

            // Validar se a data bate com o dia do culto
            if ($dt_escala && $cultoId) {
                $dataCarbon = Carbon::parse($dt_escala);
                $culto = Culto::find($cultoId);

                if ($culto) {
                    $diaSemanaForm = $dataCarbon->dayOfWeek;
                    $diaSemanaCulto = $this->converterDiaSemana($culto->dia_da_semana);

                    if ($diaSemanaForm !== $diaSemanaCulto) {
                        $validator->errors()->add('dt_escala', 'A data não corresponde ao dia da semana do culto.');
                    }
                }
            }

            // Validar se o professor pertence à classe
            if ($classeId && $professorId) {
                $professor = Professor::with('classeAlunos')->find($professorId);

                if (!$professor || !optional($professor->classeAlunos)->contains($classeId)) {
                    $validator->errors()->add('professor_id', 'O professor selecionado não pertence à classe escolhida.');
                }
            }

            // Verifica se já existe outro professor escalado no mesmo culto, classe e data
            if ($dt_escala && $cultoId && $classeId) {
                $escalaExistente = Escala::where('dt_escala', $dt_escala)
                    ->where('culto_id', $cultoId)
                    ->where('classe_id', $classeId)
                    ->when($this->route('escala'), function ($query) {
                        // Ignora a própria escala em caso de edição
                        $query->where('id', '!=', $this->route('escala')->id);
                    })
                    ->exists();

                if ($escalaExistente) {
                    $validator->errors()->add('classe_id', 'Já existe um professor escalado para esta classe, culto e data.');
                }
            }
        });
    }

    // Converte "domingo", "segunda", etc. em índice numérico
    protected function converterDiaSemana(string $dia): int
    {
        return match(strtolower($dia)) {
            'domingo' => 0,
            'segunda', 'segunda-feira' => 1,
            'terça', 'terça-feira', 'terca-feira', 'terca' => 2,
            'quarta', 'quarta-feira' => 3,
            'quinta', 'quinta-feira' => 4,
            'sexta', 'sexta-feira' => 5,
            'sábado', 'sabado', 'sábado' => 6,
            default => -1,
        };
    }

}
