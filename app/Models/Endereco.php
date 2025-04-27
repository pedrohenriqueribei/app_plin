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

    //relacionamento
    public function mae() {
        return $this->belongsTo(Mae::class);
    }

    //relacionamento
    public function pai() {
        return $this->belongsTo(Pai::class);
    }

    public function igreja() {
        return $this->belongsTo(Igreja::class);
    }
}
