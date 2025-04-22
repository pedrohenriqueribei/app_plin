<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Crianca extends Model
{
    //guardar registro
    use SoftDeletes;
    
    protected $fillable = [
        'nome',
        'data_nasc',
        'sexo',
        'membro',
        'alergias',
        'restricao_alimentar',
        'pne',
        'medicamentos'
    ];

    /**
     * Uma criança precisa ter
     * - Pai()
     * - Mãe()
     * - E/ou ResponsavelLegal()
     * - Idade()
     * - Classe()
     * - foto
     * - medidas()
     */

}
