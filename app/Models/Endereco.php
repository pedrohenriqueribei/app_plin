<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Endereco extends Model
{
    //

    protected $fillable = [
        'descricao',
        'logradouro',
        'cep',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'pais'
    ];
}
