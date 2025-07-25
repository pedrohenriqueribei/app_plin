<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParcelaContrato extends Model
{
    //tabela
    protected $table = 'parcelas_contrato';

    protected $fillable = [
        'contrato_id',
        'vl_parcela',
        'dt_vencimento',
        'dt_pagemento',
        'forma_pagamento',
        'status'
    ];

    public function contrato(): BelongsTo {
        return $this->belongsTo(Contrato::class);
    }
}
