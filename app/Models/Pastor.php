<?php

namespace App\Models;

use App\Enums\EstadoCivil;
use App\Enums\Sexo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pastor extends Model
{
    //softdeletes
    use SoftDeletes;

    protected $table = 'pastores';

    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'estado_civil',
        'telefone',
        'dt_nasc',
        'dt_entrada',
        'dt_saida',
        'foto',
        'sexo'
    ];
    
    //enum
    public function getEstadoCivilEnumAttribute() {
        return EstadoCivil::from($this->attributes['estado_civil'])->label();
    }

    public function getSexoEnumAttribute() {
        $sexo = $this->attributes['sexo'] ?? null;

        if (!$sexo || !in_array($sexo, array_column(Sexo::cases(), 'value'))) {
            return null; // ou 'Não informado', se preferir
        }

        return Sexo::from($sexo)->label();
    }
}
