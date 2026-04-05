<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;

class Integrante extends Model
{
    use HasAudit;
    
    //nome da tabela
    protected $table = 'integrantes_equipes';

    protected $fillable = [
        'equipe_id',
        'integrante_id',
        'integrante_type',
        'tarefa',
        'realizado',
        'dt_realizado',
    ];

    protected $casts = [
        'realizado' => 'boolean',
        'dt_realizado' => 'datetime',
    ];

    public function equipe()
    {
        return $this->belongsTo(Equipe::class);
    }

    public function integrante()
    {
        return $this->morphTo();
    }

    /**
     * Auditoria
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            $model->created_by = auth('coordenador')->id();
        });

        static::updating(function ($model) {
            $model->updated_by = auth('coordenador')->id();
        });
    }

    public function criador()
    {
        return $this->belongsTo(Coordenador::class, 'created_by');
    }

    public function atualizador()
    {
        return $this->belongsTo(Coordenador::class, 'updated_by');
    }
}
