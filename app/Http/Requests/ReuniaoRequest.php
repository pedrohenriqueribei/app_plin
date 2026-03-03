<?php

namespace App\Http\Requests;

use App\Models\Reuniao;
use Illuminate\Foundation\Http\FormRequest;

class ReuniaoRequest extends FormRequest
{
    /**
     * Autorizar requisição
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],

            'descricao' => ['nullable', 'string'],

            'data' => ['required', 'date'],

            'hora_inicio' => ['required', 'date_format:H:i'],

            'hora_fim' => ['nullable', 'date_format:H:i', 'after:hora_inicio'],

            'local' => ['nullable', 'string', 'max:255'],

            'online' => ['nullable', 'boolean'],

            'link_reuniao' => ['nullable', 'url'],

            'tipo' => [
                'required',
                'in:professores,coordenacao,pais,geral'
            ],

            'status' => [
                'nullable',
                'in:agendada,realizada,cancelada'
            ],
        ];
    }

    /**
     * Mensagens personalizadas
     */
    public function messages(): array
    {
        return [

            'titulo.required' => 'O título da reunião é obrigatório.',

            'data.required' => 'A data da reunião é obrigatória.',

            'hora_inicio.required' => 'Informe o horário de início.',

            'hora_fim.after' => 'O horário de término deve ser após o horário de início.',

            'link_reuniao.url' => 'Informe um link válido para a reunião online.',

            'tipo.required' => 'Selecione o tipo da reunião.',

        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'online' => $this->has('online'),
        ]);
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            if (!$this->hora_inicio || !$this->hora_fim) {
                return;
            }

            $query = Reuniao::where('igreja_id', $this->route('igreja')->id)
                ->whereDate('data', $this->data)
                ->where(function ($q) {
                    $q->where('hora_inicio', '<', $this->hora_fim)
                    ->where('hora_fim', '>', $this->hora_inicio);
                });

            // Se for UPDATE, ignorar a própria reunião
            if ($this->route('reuniao')) {
                $query->where('id', '!=', $this->route('reuniao')->id);
            }

            if ($query->exists()) {
                $validator->errors()->add(
                    'hora_inicio',
                    'Já existe uma reunião agendada nesse horário.'
                );
            }

        });
    }
}