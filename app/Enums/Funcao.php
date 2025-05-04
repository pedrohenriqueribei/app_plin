<?php

namespace App\Enums;

enum Funcao : string
{
    //funções de admin na plataforma
    //tipos
    case CEO = 'CEO';
    case GERENTE = 'Gerente';
    case LIDER_TECNICO = 'Líder Técnico';
    case DESENVOLVEDOR = 'Desenvolvedor';
    case VENDEDOR = 'Vendedor';

    public function label(): string {
        return match($this) {
            self::CEO => 'CEO',
            self::GERENTE => 'Gerente',
            self::LIDER_TECNICO => 'Líder Técnico',
            self::DESENVOLVEDOR => 'Desenvolvedor(a)',
            self::VENDEDOR => 'Vendedor(a)'
        };
    }
}
