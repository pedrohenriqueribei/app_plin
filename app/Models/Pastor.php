<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pastor extends Model
{
    //softdeletes
    use SoftDeletes;

    protected $table = 'pastores';

    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'estado_civil',
        'telefone',
        'dt_nasc',
        'dt_entrada',
        'dt_saida',
        'foto'
    ];
}
