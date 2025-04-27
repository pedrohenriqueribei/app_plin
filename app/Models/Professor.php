<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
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
