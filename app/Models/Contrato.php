<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contrato extends Model
{
    //tabela
    protected $table = 'contratos';

    protected $fillable = [
        'nome_contrato',
        'descricao',
        'tipo_contrato',
        'data_contrato',
        'inicio_contrato',
        'termino_contrato',
        'status_contrato',
        'dt_pagamento',
        'vl_contrato',
        'condicao_pagamento',
        'quantidade_parcelas',
        'vl_parcela',
        'status_pagamento',
        'nome_responsavel',
        'telefone',
        'informacoes_adicionais',
        'clausulas',
        'observacoes',
        'igreja_id',
        'coordenador_id'
    ];

    //igreja
    public function igreja(): BelongsTo {
        return $this->belongsTo(Igreja::class);
    }

    //coordenador
    public function coordenador() : BelongsTo {
        return $this->belongsTo(Coordenador::class);
    }

    //parcelas
    public function parcelas() : HasMany {
        return $this->hasMany(ParcelaContrato::class);
    }

    //data inicio formatado
    public function getDtInicioContratoFormatadoAttribute()
    {
        return Carbon::parse($this->inicio_contrato)->format('d/m/Y');
    }

    //data termino formatado
    public function getDtTerminoContratoFormatadoAttribute()
    {
        return Carbon::parse($this->termino_contrato)->format('d/m/Y');
    }

    //data contrato
    public function getDtContratoFormatadoAttribute() {
        return Carbon::parse($this->data_contrato)->format('d/m/Y');
    }

    //data pagamento
    public function getDtPagamentoFormatadoAttribute() {
        return Carbon::parse($this->dt_pagamento)->format('d/m/Y');
    }
    
    //valor contrato
    public function getVlContratoFormatadoAttribute(): ?string
    {
        return $this->vl_contrato !== null
            ? 'R$ ' . number_format($this->vl_contrato, 2, ',', '.')
            : null;
    }

    //verifica se todas as parcelas estão pagas
    public function todasParcelasPagas(): bool
    {
        return $this->parcelas->every(fn($parcela) => $parcela->status === 'pago');
    }
}
