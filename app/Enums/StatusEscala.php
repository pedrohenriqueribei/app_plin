<?php

namespace App\Enums;

enum StatusEscala : int
{
    //
    case NAO_INICIADO = 0;
    case ESCALADO = 1;
    case CONFIRMADO = 2;
    case PRESENTE = 3;
    case SUBSTITUIDO = -1;
    case NAO_CONFIRMADO = -2;
    case AUSENTE = -3;
    case CANCELADO = -4;

    public function label() : string {
        return match($this) {
            self::NAO_INICIADO => 'Não iniciado',
            self::ESCALADO => 'Escalado',
            self::CONFIRMADO => 'Confirmado',
            self::PRESENTE => 'Presente',
            self::SUBSTITUIDO => 'Substituído',
            self::NAO_CONFIRMADO => 'Não confirmado',
            self::AUSENTE => 'Ausente',
            self::CANCELADO => 'Cancelado',
        };
    }

    public static function fromValue (int $value) : ?self {
        return collect(self::cases())->first(fn($case) => $case->value === $value);
    }
}
