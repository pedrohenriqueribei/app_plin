<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipe extends Model
{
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
}
