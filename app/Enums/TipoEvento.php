<?php

namespace App\Enums;

enum TipoEvento : string
{
    //tipos de eventos
    case CONGRESSO = 'congresso';
    case ACAMPAMENTO = 'acampamento';
    case CAMPANHA = 'campanha';
    case FESTA = 'festa';
    case ANIVERSARIO = 'aniversario';
    case DIA_DAS_CRIANCAS = 'dia_das_criancas';
    case DATA_COMEMORATIVA = 'data_comemorativa';
    case ATIVIDADE_EXTRA = 'atividade_extra';

    public function label(): string {
        return match($this) {
            self::CONGRESSO => 'Congresso',
            self::ACAMPAMENTO => 'Acampamento',
            self::CAMPANHA => 'Campanha',
            self::FESTA => 'Festa',
            self::ANIVERSARIO => 'Aniversário',
            self::DIA_DAS_CRIANCAS => 'Dia das Crianças',
            self::DATA_COMEMORATIVA => 'Data Comemorativa',
            self::ATIVIDADE_EXTRA => "Atividade Extra"
        };
    }
}
