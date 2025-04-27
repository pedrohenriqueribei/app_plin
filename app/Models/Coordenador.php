<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coordenador extends Model
{
    //definir nome da tabela de coordenadores
    protected $table = 'coordenadores';

    //definir variaveis fillable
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

    //relacionamentos
}
