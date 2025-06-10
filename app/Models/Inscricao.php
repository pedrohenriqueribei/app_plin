<?php

namespace App\Models;

use App\Enums\StatusPagamento;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inscricao extends Model
{
    
    use HasFactory;
    
    //nome da tabela
    protected $table = 'inscricoes';

    //atributos
    protected $fillable = [
        
        'evento_id',
        'crianca_id',
        'mae_id',
        'pai_id',
        'status_pagamento',
        'comprovante',
        'igreja_id',
    ];

    protected $casts = [
        'status_pagamento' => StatusPagamento::class
    ];

    //evento
    public function evento()
    {
        return $this->belongsTo(Evento::class);
    }

    //criança
    public function crianca()
    {
        return $this->belongsTo(Crianca::class);
    }

    //mae
    public function mae() {
        return $this->belongsTo(Mae::class);
    }

    //pai
    public function pai() {
        return $this->belongsTo(Pai::class);
    }

    //classe
    public function classe() {
        return $this->belongsTo(ClasseAluno::class);
    }

    //igreja
    public function igreja()
    {
        return $this->belongsTo(Igreja::class);
    }

    //exibir o enum
    public function getStatusPagamentoLabelAttribute(): string {
        return $this->status_pagamento?->label() ?? 'Desconhecido';
    }
}
