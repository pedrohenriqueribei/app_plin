<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResponsavelLegal extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'nome',
        'cpf',
        'grau_parentesco',
        'telefone',
        'email',
        'data_nasc',
        'estado_civil',
        'membro',
        'batizado',
        'obreira',
        'lider'
    ];
}
