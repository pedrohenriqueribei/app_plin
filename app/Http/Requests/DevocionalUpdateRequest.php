<?php

namespace App\Http\Requests;

use App\Enums\DiaSemana;
use App\Enums\StatusDevocional;
use App\Models\DevocionalTarefa; // Substitua pelo namespace correto da sua Model de Tarefa
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class DevocionalUpdateRequest extends FormRequest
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

            /*
            |--------------------------------------------------------------------------
            | DEVOCIONAL
            |--------------------------------------------------------------------------
            */

            'titulo' => [
                'required',
                'string',
                'max:255',
            ],

            'descricao' => [
                'nullable',
                'string',
            ],

            'data_inicio' => [
                'required',
                'date',
            ],

            'data_fim' => [
                'nullable',
                'date',
                'after_or_equal:data_inicio',
            ],

            'status' => [
                'required',
                new Enum(StatusDevocional::class),
            ],

            /*
            |--------------------------------------------------------------------------
            | TAREFAS
            |--------------------------------------------------------------------------
            */

            'tarefas' => [
                'required',
                'array',
                'min:1',
            ],

            'tarefas.*.id' => [
                'nullable',
                'integer',
                Rule::exists(DevocionalTarefa::class, 'id'),
            ],

            'tarefas.*.titulo' => [
                'required',
                'string',
                'max:255',
            ],

            'tarefas.*.imagem' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'tarefas.*.dia_semana' => [
                'nullable',
                new Enum(DiaSemana::class),
            ],

            'tarefas.*.sugestao_leitura' => [
                'nullable',
                'string',
            ],
            
            'tarefas.*.video_texto' => [
                'nullable',
                'string',
                'max:255',
            ],

            'tarefas.*.video_url' => [
                'nullable',
                'url',
                'max:500',
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | DEVOCIONAL
            |--------------------------------------------------------------------------
            */

            'titulo.required' => 'O título do devocional é obrigatório.',
            'titulo.max' => 'O título deve ter no máximo 255 caracteres.',

            'data_inicio.required' => 'A data de início é obrigatória.',

            'data_fim.after_or_equal' =>
                'A data de fim deve ser maior ou igual à data de início.',

            'status.required' => 'O status do devocional é obrigatório.',

            /*
            |--------------------------------------------------------------------------
            | TAREFAS
            |--------------------------------------------------------------------------
            */

            'tarefas.required' =>
                'Adicione pelo menos uma tarefa.',

            'tarefas.array' =>
                'Formato inválido para tarefas.',

            'tarefas.min' =>
                'O devocional deve possuir ao menos uma tarefa.',

            'tarefas.*.id.exists' =>
                'A tarefa informada para atualização não foi encontrada.',

            'tarefas.*.titulo.required' =>
                'O título da tarefa é obrigatório.',

            'tarefas.*.imagem.image' =>
                'O arquivo enviado deve ser uma imagem.',

            'tarefas.*.imagem.mimes' =>
                'A imagem deve ser JPG, JPEG, PNG ou WEBP.',

            'tarefas.*.imagem.max' =>
                'A imagem deve ter no máximo 5MB.',

            'tarefas.*.video_texto.max' =>
                'O texto do vídeo deve ter no máximo 255 caracteres.',

            'tarefas.*.video_url.url' =>
                'A URL do vídeo deve ser válida.',

            'tarefas.*.video_url.max' =>
                'A URL do vídeo deve ter no máximo 500 caracteres.',
        ];
    }

    /**
     * Friendly attribute names.
     */
    public function attributes(): array
    {
        return [

            'titulo' => 'título',
            'descricao' => 'descrição',
            'data_inicio' => 'data de início',
            'data_fim' => 'data de fim',
            'status' => 'status',

            'tarefas.*.id' => 'ID da tarefa',
            'tarefas.*.titulo' => 'título da tarefa',
            'tarefas.*.imagem' => 'imagem da tarefa',
            'tarefas.*.dia_semana' => 'dia da semana',
            'tarefas.*.sugestao_leitura' => 'sugestão de leitura',
            'tarefas.*.video_texto' => 'texto do vídeo',
            'tarefas.*.video_url' => 'URL do vídeo',
        ];
    }
}