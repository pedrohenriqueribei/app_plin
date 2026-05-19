<?php

namespace App\Http\Requests;

use App\Enums\StatusEscala;
use App\Models\Culto;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class EscalaCoordenadorRequest extends FormRequest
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

            'professor_id' => [
                'nullable',
                'exists:professores,id',
                'required_without:professor_apoio'
            ],

            'professor_apoio' => [
                'nullable',
                'exists:professores,id',
                'required_without:professor_id',
                'different:professor_id'
            ],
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

            'professor_id.exists' =>
                'O professor titular selecionado é inválido.',

            'professor_apoio.exists' =>
                'O professor de apoio selecionado é inválido.',

            'professor_id.required_without' =>
                'Informe um professor titular ou um professor de apoio.',

            'professor_apoio.required_without' =>
                'Informe um professor titular ou um professor de apoio.',

            'professor_apoio.different' =>
                'O professor de apoio não pode ser o mesmo que o titular.',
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
        });
    }
}