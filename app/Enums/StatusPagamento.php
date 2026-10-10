<?php

namespace App\Enums;

enum StatusPagamento : int
{
    //
    case PENDENTE = 0;
    case CONCLUIDO = 1;
    case CANCELADO = -1;
    case ISENTO = 2;
    case GRATUITO = 3;

    public function label(): string
    {
        return match ($this) {
            self::PENDENTE => 'Pendente',
            self::CONCLUIDO => 'Concluído',
            self::CANCELADO => 'Cancelado',
            self::ISENTO => 'Isento',
            self::GRATUITO => 'Gratuito',
        };
    }

    public static function fromValue(int $value): ?self
    {
        return collect(self::cases())->first(fn($case) => $case->value === $value);
    }
}
