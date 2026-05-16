<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class DevocionalTarefaConcluida extends Model
{
    protected $table = 'devocional_tarefa_concluidas';

    protected $fillable = [
        'crianca_id',
        'responsavel_id',
        'responsavel_type',
        'tarefa_id',
        'data_conclusao',
    ];

    protected $casts = [
        'data_conclusao' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    public function crianca(): BelongsTo
    {
        return $this->belongsTo(Crianca::class);
    }

    public function tarefa(): BelongsTo
    {
        return $this->belongsTo(DevocionalTarefa::class, 'tarefa_id');
    }

    public function responsavel(): MorphTo
    {
        return $this->morphTo();
    }
}