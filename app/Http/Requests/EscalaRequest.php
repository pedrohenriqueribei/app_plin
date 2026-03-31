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
        // Captura o ID da escala se estiver editando, tratando objeto ou inteiro
        $escala = $this->route('escala');
        $escalaId = is_object($escala) ? $escala->id : $escala;

        return [
            
            'dt_escala' => ['required', 'date', 'date_format:Y-m-d'],   //, 'after_or_equal:today'], por enquanto permitir
            'culto_id' => ['required', 'exists:cultos,id'],
            'classe_id' => ['required', 'exists:classe_alunos,id'],
            'status' => ['nullable', 'integer', new Enum(StatusEscala::class)],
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
            ],
            'professor_apoio' => ['nullable', 'exists:professores,id'],
        ];
    }

    public function messages()
    {
        return [
            'dt_escala.required' => 'A data da escala é obrigatória.',
            'dt_escala.date' => 'A data da escala deve ser uma data válida.',
            'dt_escala.date_format' => 'A data deve estar no formato AAAA-MM-DD.',
            'dt_escala.after_or_equal' => 'Não é possível se escalar para uma data que já passou.',

            'culto_id.required' => 'Selecione um culto.',
            'culto_id.exists' => 'O culto selecionado não é válido.',

            'classe_id.required' => 'Selecione uma classe.',
            'classe_id.exists' => 'A classe selecionada não é válida.',

            'professor_id.required' => 'Selecione um professor.',
            'professor_id.exists' => 'O professor selecionado não é válido.',
            'professor_id.unique' => 'Você já está escalado para este culto nesta data.',

            'professor_apoio.exists' => 'O professor de apoio selecionado não é válido.',
            'professor_apoio.different' => 'O professor de apoio não pode ser o mesmo que o titular.',

            'igreja_id.exists' => 'A igreja selecionada é inválida.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Captura o status e garante que seja tratado como inteiro para o Enum
            $statusRaw = $this->input('status');
            $status = is_numeric($statusRaw) ? (int) $statusRaw : $statusRaw;

            // Agora o isNegativo não dará erro de tipo
            if ($status !== null && StatusEscala::isNegativo($status)) {
                return;
            }
            
            $dt_escala = $this->input('dt_escala');
            $cultoId = $this->input('culto_id');
            $classeId = $this->input('classe_id');
            $professorId = $this->input('professor_id');

            // 1. Validar se a data bate com o dia do culto
            if ($dt_escala && $cultoId) {
                try {
                    $dataCarbon = Carbon::parse($dt_escala);
                    $culto = Culto::find($cultoId);

                    if ($culto) {
                        $diaSemanaForm = $dataCarbon->dayOfWeek;
                        // Usei trim e strtolower para garantir a comparação
                        $diaSemanaCulto = $this->converterDiaSemana(trim($culto->dia_da_semana));

                        if ($diaSemanaForm !== $diaSemanaCulto) {
                            $validator->errors()->add('dt_escala', 'Este culto não acontece no dia da semana selecionado.');
                        }
                    }
                } catch (\Exception $e) {
                    // Evita crash se a data for bizarra
                }
            }

            // 2. Validar se o professor pertence à classe
            if ($classeId && $professorId) {
                $professor = Professor::with('classeAlunos')->find($professorId);
                
                // Verifica se a classe está na coleção de classes do professor
                if (!$professor || !$professor->classeAlunos->contains('id', $classeId)) {
                    $validator->errors()->add('classe_id', 'Você só pode se escalar em classes das quais faz parte.');
                }
            }

            // 3. Verifica se JÁ EXISTE OUTRO professor (qualquer um) na mesma classe/culto/data
            if ($dt_escala && $cultoId && $classeId) {
                $escala = $this->route('escala');
                $escalaId = is_object($escala) ? $escala->id : $escala;

                $conflitoOutroProfessor = Escala::where('dt_escala', $dt_escala)
                    ->where('culto_id', $cultoId)
                    ->where('classe_id', $classeId)
                    ->when($escalaId, function ($query) use ($escalaId) {
                        $query->where('id', '!=', $escalaId);
                    })
                    ->exists();

                if ($conflitoOutroProfessor) {
                    $validator->errors()->add('classe_id', 'Já existe um professor escalado para esta classe neste horário.');
                }
            }

            // 4. Evitar que o mesmo professor seja marcado como titular e apoio na mesma escala
            if ($this->professor_id && $this->professor_apoio && $this->professor_id == $this->professor_apoio) {
                $validator->errors()->add('professor_apoio', 'O professor de apoio não pode ser o mesmo que o titular.');
            }

            // 5. professor de apoio não pode pegar escala de titular
            $professorId = $this->input('professor_id');
            if ($professorId) {
                $professor = Professor::find($professorId);

                if ($professor && $professor->apoio) {
                    $validator->errors()->add('professor_id', 'Um professor de apoio não pode ser escalado como titular.');
                }
            }

        });
    }

    protected function converterDiaSemana(string $dia): int
    {
        return match(strtolower($dia)) {
            'domingo' => 0,
            'segunda', 'segunda-feira' => 1,
            'terça', 'terça-feira', 'terca-feira', 'terca' => 2,
            'quarta', 'quarta-feira' => 3,
            'quinta', 'quinta-feira' => 4,
            'sexta', 'sexta-feira' => 5,
            'sábado', 'sabado' => 6,
            default => -1,
        };
    }
}