<?php

namespace App\Enums;

enum StatusParticipanteReuniao : string
{
    //
    case PENDENTE = 'pendente';
    case CONFIRMADO = 'confirmado';
    case RECUSADO = 'recusado';
    case PRESENTE = 'presente';
    case AUSENTE = 'ausente' ;


    public function label(): string {
        return match($this) {
            self::PENDENTE => 'Pendente',
            self::CONFIRMADO => 'Confirmado',
            self::RECUSADO => 'Recusado',
            self::PRESENTE => 'Presente',
            self::AUSENTE => 'Ausente'
        };
    }

    public function isConfirmado(): bool
    {
        return $this === self::CONFIRMADO;
    }
}
