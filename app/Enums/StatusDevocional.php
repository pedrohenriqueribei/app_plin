<?php

namespace App\Enums;

enum StatusDevocional : string
{
    //
    case EM_CRIACAO = 'em_criacao';
    case PUBLICADO = 'publicado';
    case SUSPENSO = 'suspenso';

    public function label(): string {
        return match($this) {
            self::EM_CRIACAO => 'Em Criação',
            self::PUBLICADO => 'Publicado',
            self::SUSPENSO => 'Suspenso',
        };
    }

    // Cor do ponto principal
    public function corDot(): string 
    {
        return match($this) {
            self::EM_CRIACAO => 'bg-amber-500',
            self::PUBLICADO  => 'bg-emerald-500',
            self::SUSPENSO   => 'bg-rose-500',
        };
    }

    // Cor da animação de ping/pulse
    public function corPing(): string 
    {
        return match($this) {
            self::EM_CRIACAO => 'bg-amber-400',
            self::PUBLICADO  => 'bg-emerald-400',
            self::SUSPENSO   => 'bg-rose-400',
        };
    }
}
