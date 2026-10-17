<?php

namespace App\Enums;

enum StatusParcelaInscricao : string
{
    //
    case PENDENTE = 'pendente';
    case AGUARDANDO_CONFIRMACAO = 'aguardando_confirmacao';
    case PAGO = 'pago';
    case ISENTO = 'isento';
    case CANCELADO = 'cancelado';
    case REEMBOLSADO = 'reembolsado';
    case RECUSADO = 'Recusado';

    public function label(): string {
        return match($this) {
            self::PENDENTE => 'Pendente',
            self::AGUARDANDO_CONFIRMACAO => 'Aguardando Confirmação',
            self::PAGO => 'Pago',
            self::CANCELADO => 'Cancelado',
            self::REEMBOLSADO => 'Reembolsado',
            self::RECUSADO => 'Recusado',
            self::ISENTO => 'Isento',
        };
    }

    // Definir cores dos status
    public function color(): string
    {
        return match($this) {
            self::PAGO => 'bg-emerald-100 text-emerald-600',
            self::PENDENTE => 'bg-amber-200 text-amber-600',
            self::AGUARDANDO_CONFIRMACAO => 'bg-yellow-100 text-yellow-600',
            self::CANCELADO => 'bg-slate-100 text-slate-500',
            self::REEMBOLSADO => 'bg-blue-100 text-blue-600',
            self::RECUSADO => 'bg-red-100 text-red-600',
            default => 'bg-gray-100 text-gray-600',
        };
    }

}
