<?php

namespace App\Models;

use App\Enums\StatusParcelaInscricao;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParcelaInscricao extends Model
{
    //
    use HasFactory;

    protected $table = 'parcelas_inscricao';

    protected $fillable = [
        'inscricao_id',
        'numero_parcela',
        'valor_parcela',
        'dt_vencimento',
        'status',
        'dt_pagamento',
        'forma_pagamento',
        'comprovante',
        'confirmado_por',
    ];

    protected $casts = [
        'status' => StatusParcelaInscricao::class,
        'dt_vencimento' => 'date',
        'dt_pagamento' => 'date'
    ];

    /**
     *  SCOPES
     */
    // Aguardando Confirmação
    public function scopeAguardandoConfirmacao($query)
    {
        return $query->where('status', StatusParcelaInscricao::AGUARDANDO_CONFIRMACAO);
    }

    // Relacionamento com inscrição
    public function inscricao()
    {
        return $this->belongsTo(Inscricao::class);
    }

    // Exemplo: quem confirmou (usuário)
    public function confirmadoPor()
    {
        return $this->belongsTo(Coordenador::class, 'confirmado_por');
    }
}
