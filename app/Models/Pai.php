<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pai extends Model
{
    //guardar registro
    use SoftDeletes;
    
    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'email',
        'data_nasc',
        'estado_civil',
        'membro',
        'batizado',
        'obreiro',
        'lider',
        'membro_at'
    ];
}
