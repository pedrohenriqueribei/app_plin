<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Integrante extends Model
{
    //nome da tabela
    protected $table = 'integrantes_equipes';

    protected $fillable = [
        'equipe_id',
        'integrante_id',
        'integrante_type'
    ];

    public function equipe()
    {
        return $this->belongsTo(Equipe::class);
    }

    public function integrante()
    {
        return $this->morphTo();
    }
}
