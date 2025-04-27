<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Professor extends Model
{
    //softdeletes
    use SoftDeletes;
    
    protected $table = 'professores';

    //atributos
    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'dt_nasc',
        'estado_civil',
        'telefone',
        'dt_entrada',
        'dt_saida',
        'foto'

    ];
}
