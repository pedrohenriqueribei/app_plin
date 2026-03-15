<?php

namespace App\Enums;

enum StatusContrato : string
{
    //ativo,expirado,finalizado,cancelado
    //status de contrato
    case ATIVO = 'ativo';
    case EXPIRADO = 'expirado';
    case FINALIZADO = 'finalizado';
    case CANCELADO = 'cancelado';
    

    public function label(): string {
        return match($this) {
            self::ATIVO => 'Ativo',
            self::EXPIRADO => 'Expirado',
            self::FINALIZADO => 'Finalizado',
            self::CANCELADO => 'Cancelado'
        };
    }
}
