<?php

namespace App\Http\Requests;

use App\Models\CheckIn;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class CheckInRequest extends FormRequest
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
            'igreja_id'     => ['required', 'exists:igrejas,id'],
            'crianca_id'    => ['required', 'exists:criancas,id'],
            'culto_id'      => ['nullable', 'exists:cultos,id'],
            'evento_id'     => ['nullable', 'exists:eventos,id'],
            'observacao_responsavel' => 'nullable|string|max:500',
            //incluir regra para evitar repetição de checkin
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $criancaId = $this->input('crianca_id');
            $cultoId = $this->input('culto_id');
            $eventoId = $this->input('evento_id');

            if (is_null($cultoId) && is_null($eventoId)) {
                $validator->errors()->add('checkin', 'É necessário haver um culto ou evento.');
                return;
            }

            $jaFezCheckin = CheckIn::where('crianca_id', $criancaId)
                ->when($cultoId, fn($q) => $q->where('culto_id', $cultoId))
                ->when($eventoId, fn($q) => $q->where('evento_id', $eventoId))
                ->whereDate('created_at', now()->toDateString())
                ->exists();

            if ($jaFezCheckin) {
                $validator->errors()->add('checkin', "Já existe check-in para esta criança neste culto ou evento hoje.");
            }
        });
    }

}
