<?php

namespace App\Models;

use App\Enums\EstadoCivil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coordenador extends Model
{
    //usar softdeletes
    use SoftDeletes;
    
    //definir nome da tabela de coordenadores
    protected $table = 'coordenadores';

    //definir variaveis fillable
    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'dt_nasc',
        'estado_civil',
        'telefone',
        'dt_entrada',
        'dt_saida',
        'foto'
    ];

    //relacionamentos

    //enums
    //enum
    public function getEstadoCivilEnumAttribute() {
        return EstadoCivil::from($this->attributes['estado_civil'])->label();
    }

    public function getPrimeiroNomeAttribute(): ?string
    {
        $nomes = explode(' ', trim($this->attributes['nome']));
        return $nomes[0] ?? null;
    }

    public function getUltimoNomeAttribute(): ?string
    {
        $nomes = explode(' ', trim($this->attributes['nome']));
        $quantidadeNomes = count($nomes);
        return $quantidadeNomes > 1 ? $nomes[$quantidadeNomes - 1] : null;
    }
}
