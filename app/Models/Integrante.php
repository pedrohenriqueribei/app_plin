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
    public function criador()
    {
        return $this->morphTo(null, 'created_by_type', 'created_by');
    }

    public function atualizador()
    {
        return $this->morphTo(null, 'updated_by_type', 'updated_by');
    }
}
