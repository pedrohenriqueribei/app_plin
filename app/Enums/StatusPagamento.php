<?php

namespace App\Enums;

enum StatusPagamento : int
{
    //
    case PENDENTE = 0;
    case PAGO = 1;
    case CANCELADO = -1;
    case ISENTO = 2;

    public function label(): string
    {
        return match ($this) {
            self::PENDENTE => 'Pendente',
            self::PAGO => 'Pago',
            self::CANCELADO => 'Cancelado',
            self::ISENTO => 'Isento',
        };
    }

    public static function fromValue(int $value): ?self
    {
        return collect(self::cases())->first(fn($case) => $case->value === $value);
    }
}
