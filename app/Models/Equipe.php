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
    public function criador()
    {
        return $this->morphTo(null, 'created_by_type', 'created_by');
    }

    public function atualizador()
    {
        return $this->morphTo(null, 'updated_by_type', 'updated_by');
    }
}
