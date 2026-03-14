<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contato extends Model
{
    //

    protected $fillable = [
        'user_id',
        'assunto',
        'prioridade',
        'mensagem',
        'lido',
        'resposta_adm',
        'respondido_em'
    ];

    
}
