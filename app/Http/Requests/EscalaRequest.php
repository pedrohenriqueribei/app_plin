<?php

namespace App\Http\Requests;

use App\Enums\StatusEscala;
use App\Models\Culto;
use App\Models\Escala;
use App\Models\Professor;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class EscalaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $escala = $this->route('escala');
        $escalaId = is_object($escala) ? $escala->id : $escala;

        return [
            'dt_escala' => ['required', 'date', 'date_format:Y-m-d'],
            'culto_id' => ['required', 'exists:cultos,id'],
            'classe_id' => ['required', 'exists:classe_alunos,id'],
            'igreja_id' => ['required', 'exists:igrejas,id'],

            'status' => ['nullable', new Enum(StatusEscala::class)],

            // 🔥 AQUI ESTÁ A CORREÇÃO PRINCIPAL
            'professor_id' => [
                'nullable',
                'exists:professores,id',
                'required_without:professor_apoio',
                Rule::unique('escalas')
                    ->where(function ($query) {
                        return $query->where('dt_escala', $this->dt_escala)
                            ->where('culto_id', $this->culto_id)
                            ->where('classe_id', $this->classe_id);
                    })
                    ->ignore($escalaId),
            ],

            'professor_apoio' => [
                'nullable',
                'exists:professores,id',
                'required_without:professor_id',
                'different:professor_id',            ],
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

            'professor_id.exists' => 'O professor selecionado não é válido.',
            'professor_id.unique' => 'Já existe uma escala para esta classe neste culto e data.',

            'professor_apoio.exists' => 'O professor de apoio selecionado não é válido.',
            'professor_apoio.different' => 'O professor de apoio não pode ser o mesmo que o titular.',

            'igreja_id.required' => 'A igreja é obrigatória.',
            'igreja_id.exists' => 'A igreja selecionada é inválida.',

            'professor_id.required_without' => 'Informe um professor titular ou um professor de apoio.',
            'professor_apoio.required_without' => 'Informe um professor titular ou um professor de apoio.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            $status = $this->input('status');

            if ($status !== null && StatusEscala::isNegativo((int)$status)) {
                return;
            }

            $dt_escala = $this->input('dt_escala');
            $cultoId = $this->input('culto_id');
            $classeId = $this->input('classe_id');
            $professorId = $this->input('professor_id');

            // ✅ 1. Validar dia do culto
            if ($dt_escala && $cultoId) {
                try {
                    $dataCarbon = Carbon::parse($dt_escala);
                    $culto = Culto::find($cultoId);

                    if ($culto) {
                        $diaSemanaForm = $dataCarbon->dayOfWeek;
                        $diaSemanaCulto = $this->converterDiaSemana($culto->dia_da_semana);

                        if ($diaSemanaCulto !== -1 && $diaSemanaForm !== $diaSemanaCulto) {
                            $validator->errors()->add('dt_escala', 'Este culto não acontece neste dia da semana.');
                        }
                    }
                } catch (\Exception $e) {}
            }

            // ✅ 2. Professor pertence à classe (SÓ SE tiver professor)
            if ($classeId && $professorId) {
                $professor = Professor::with('classeAlunos')->find($professorId);

                if (!$professor || !$professor->classeAlunos->contains('id', $classeId)) {
                    $validator->errors()->add('classe_id', 'Você só pode se escalar em classes das quais faz parte.');
                }
            }

            // ✅ 3. Garantir apenas UMA escala por classe/culto/data
            if ($dt_escala && $cultoId && $classeId) {
                $escala = $this->route('escala');
                $escalaId = is_object($escala) ? $escala->id : $escala;

                $exists = Escala::where('dt_escala', $dt_escala)
                    ->where('culto_id', $cultoId)
                    ->where('classe_id', $classeId)
                    ->when($escalaId, fn($q) => $q->where('id', '!=', $escalaId))
                    ->exists();

                if ($exists) {
                    $validator->errors()->add('classe_id', 'Já existe uma escala para essa classe neste horário.');
                }
            }

            // ✅ 4. Professor de apoio não pode ser titular
            if ($this->professor_id && $this->professor_apoio &&
                $this->professor_id == $this->professor_apoio) {
                $validator->errors()->add('professor_apoio', 'O professor de apoio não pode ser o mesmo que o titular.');
            }

            // ✅ 5. Professor de apoio não pode ser titular
            if ($professorId) {
                $professor = Professor::find($professorId);

                if ($professor && $professor->apoio) {
                    $validator->errors()->add('professor_id', 'Professor de apoio não pode ser titular.');
                }
            }
        });
    }

    protected function converterDiaSemana(string $dia): int
    {
        return match(strtolower(trim($dia))) {
            'domingo' => 0,
            'segunda', 'segunda-feira' => 1,
            'terça', 'terça-feira', 'terca', 'terca-feira' => 2,
            'quarta', 'quarta-feira' => 3,
            'quinta', 'quinta-feira' => 4,
            'sexta', 'sexta-feira' => 5,
            'sábado', 'sabado' => 6,
            default => -1,
        };
    }
}