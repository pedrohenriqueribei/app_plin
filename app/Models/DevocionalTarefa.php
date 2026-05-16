<?php

namespace App\Models;

use App\Enums\DiaSemana;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DevocionalTarefa extends Model
{
    protected $table = 'devocional_tarefas';

    protected $fillable = [
        'devocional_id',
        'titulo',
        'ordem',
        'imagem',
        'dia_semana',
        'video_texto',
        'video_url',
        'sugestao_leitura',
    ];


    protected $casts = [
        'dia_semana' => DiaSemana::class,
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    public function devocional(): BelongsTo
    {
        return $this->belongsTo(Devocional::class);
    }

    public function conclusoes(): HasMany
    {
        return $this->hasMany(DevocionalTarefaConcluida::class, 'tarefa_id');
    }
}