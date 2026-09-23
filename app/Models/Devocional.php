<?php

namespace App\Models;

use App\Enums\StatusDevocional;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Devocional extends Model
{
    //
    protected $table = 'devocionais';

    protected $fillable = [
        'titulo',
        'descricao',
        'data_inicio',
        'data_fim',
        'status_devocional',
        'igreja_id',
        'created_by_type',
        'created_by_id',
        'updated_by_type',
        'updated_by_id',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'status_devocional' => StatusDevocional::class, 
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    public function tarefas(): HasMany
    {
        return $this->hasMany(DevocionalTarefa::class);
    }

    public function igreja(): BelongsTo
    {
        return $this->belongsTo(Igreja::class);
    }

    public function createdBy(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'created_by_type', 'created_by');
    }

    public function updatedBy(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'updated_by_type', 'updated_by');
    }

}
