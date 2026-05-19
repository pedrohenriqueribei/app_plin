<?php

namespace App\Http\Requests;

use App\Enums\StatusEscala;
use App\Models\Culto;
use App\Models\Escala;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class EscalaProfessorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dt_escala' => ['required', 'date', 'date_format:Y-m-d'],
            'culto_id' => ['required', 'exists:cultos,id'],
            'classe_id' => ['required', 'exists:classe_alunos,id'],
            'igreja_id' => ['required', 'exists:igrejas,id'],

            'status' => ['nullable', new Enum(StatusEscala::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'dt_escala.required' => 'A data da escala é obrigatória.',
            'dt_escala.date' => 'A data da escala deve ser uma data válida.',
            'dt_escala.date_format' => 'A data deve estar no formato AAAA-MM-DD.',

            'culto_id.required' => 'Selecione um culto.',
            'culto_id.exists' => 'O culto selecionado não é válido.',

            'classe_id.required' => 'Selecione uma classe.',
            'classe_id.exists' => 'A classe selecionada não é válida.',

            'igreja_id.required' => 'A igreja é obrigatória.',
            'igreja_id.exists' => 'A igreja selecionada é inválida.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            $status = $this->input('status');

            // Status negativos ignoram validações de escala
            if ($status !== null && StatusEscala::isNegativo((int)$status)) {
                return;
            }

            $dt_escala = $this->input('dt_escala');
            $cultoId = $this->input('culto_id');
            $classeId = $this->input('classe_id');

            $professor = $this->route('professor');

            $escalaRoute = $this->route('escala');
            $escalaId = is_object($escalaRoute)
                ? $escalaRoute->id
                : $escalaRoute;

            // Validar dia do culto
            if ($dt_escala && $cultoId) {

                try {

                    $dataCarbon = Carbon::parse($dt_escala);
                    $culto = Culto::find($cultoId);

                    if ($culto) {

                        $diaSemanaForm = $dataCarbon->dayOfWeek;
                        $diaSemanaCulto = $culto->dia_da_semana->numero();

                        if (
                            $diaSemanaCulto !== -1 &&
                            $diaSemanaForm !== $diaSemanaCulto
                        ) {
                            $validator->errors()->add(
                                'dt_escala',
                                'Este culto não acontece neste dia da semana.'
                            );
                        }
                    }

                } catch (\Exception $e) {}
            }

            // Professor pertence à classe
            if ($classeId && $professor && !$professor->apoio) {

                if (!$professor->classeAlunos->contains('id', $classeId)) {

                    $validator->errors()->add(
                        'classe_id',
                        'Você só pode se escalar em classes das quais faz parte.'
                    );
                }
            }

            // Validar conflito de escala
            if ($dt_escala && $cultoId && $classeId && $professor) {

                $escala = Escala::where('dt_escala', $dt_escala)
                    ->where('culto_id', $cultoId)
                    ->where('classe_id', $classeId)
                    ->when($escalaId, function ($query) use ($escalaId) {
                        $query->where('id', '!=', $escalaId);
                    })
                    ->first();

                if ($escala) {

                    if ($professor->apoio) {

                        if ($escala->professor_apoio) {

                            $validator->errors()->add(
                                'classe_id',
                                'Esta escala já possui um professor de apoio.'
                            );
                        }

                    } else {

                        if ($escala->professor_id) {

                            $validator->errors()->add(
                                'classe_id',
                                'Esta escala já possui um professor titular.'
                            );
                        }
                    }
                }
            }
        });
    }
}