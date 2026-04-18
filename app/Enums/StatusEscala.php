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

    //valores positivos
    public static function positivos(): array
    {
        return [
            self::NAO_INICIADO->value,
            self::ESCALADO->value,
            self::CONFIRMADO->value,
            self::PRESENTE->value,
        ];
    }

    //valores de controle dos coordenadores
    public static function controle(): array
    {
        return [
            self::NAO_INICIADO->value,
            self::ESCALADO->value,
            self::CONFIRMADO->value,
            self::PRESENTE->value,
            self::NAO_CONFIRMADO->value,
            self::AUSENTE->value,
        ];
    }

    //valores negativos
    public static function isNegativo(StatusEscala|int $status): bool
    {
        $valor = $status instanceof self ? $status->value : $status;

        return in_array($valor, [
            self::SUBSTITUIDO->value,
            self::NAO_CONFIRMADO->value,
            self::AUSENTE->value,
            self::CANCELADO->value,
        ]);
    }

    /**
     * Cores dos Enums
     */
    public function color() : string {
        return match($this) {
            self::NAO_INICIADO => 'yellow',
            self::ESCALADO => 'amber',
            self::CONFIRMADO => 'green',
            self::PRESENTE => 'blue',
            self::NAO_CONFIRMADO => 'rose',
            default => 'gray',
        };
    }

    /**
     * Escalas que pode se editadas pelo usuário
     */
    public function isEditavel(): bool
    {
        return match($this) {
            self::NAO_INICIADO, 
            self::CONFIRMADO, 
            self::NAO_CONFIRMADO, 
            self::ESCALADO => true,
            default => false,
        };
    }
}
