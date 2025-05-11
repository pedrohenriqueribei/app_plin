<?php

namespace App\Enums;

enum DiaSemana : string
{
    //dias da semana
    
    case DOMINGO = 'domingo';
    case SEGUNDA_FEIRA = 'segunda-feira';
    case TERCA_FEIRA = 'terca-feira';
    case QUARTA_FEIRA = 'quarta-feira';
    case QUINTA_FEIRA = 'quinta-feira';
    case SEXTA_FEIRA = 'sexta-feira';
    case SABADO = 'sabado';

    public function label() : String {
        return match($this) {
            self::DOMINGO => 'Domingo',
            self::SEGUNDA_FEIRA => 'Segunda-feira',
            self::TERCA_FEIRA => 'Terça-feira',
            self::QUARTA_FEIRA => 'Quarta-feira',
            self::QUINTA_FEIRA => 'Quinta-feira',
            self::SEXTA_FEIRA => 'Sexta-feira',
            self::SABADO => 'Sábado',
        };
    }
}
