<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;

class Equipe extends Model
{
    use HasAudit;
    
    //nome da tabela
    protected $table = 'equipes_eventos';
    
    protected $fillable = ['nome', 'descricao', 'evento_id'];

    public function evento()
    {
        return $this->belongsTo(Evento::class);
    }

    public function integrantes()
    {
        return $this->hasMany(Integrante::class);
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
