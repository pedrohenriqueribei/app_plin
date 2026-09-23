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
}
