<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mae extends Model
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
        'batizada',
        'obreira',
        'lider',
        'membro_at'
    ];

    /**
     * - Filhos()
     * - Enderecos()
     * - login
     */
}
