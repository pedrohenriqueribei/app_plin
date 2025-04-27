<?php

namespace App\Enums;

enum TipoIgreja: string
{
    //tipos
    case SEDE = 'sede';
    case CONGREGACAO = 'congregacao';

    public function label(): string {
        return match($this) {
            self::SEDE => 'Sede',
            self::CONGREGACAO => 'Congregação'
        };
    }
}
