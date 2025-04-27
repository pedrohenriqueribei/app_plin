<?php

namespace App\Models;

use App\Enums\Sexo;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Crianca extends Model
{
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
        'medicamentos',
        'foto'
    ];

    //mãe da criança
    public function mae(){
        return $this->belongsTo(Mae::class, 'mae_id');
    }

    //pai da criança
    public function pai() {
        return $this->belongsTo(Pai::class, 'pai_id');
    }

    public function getIdade()
    {
        return Carbon::parse($this->data_nasc)->age;
    }

    //Enum Sexo
    public function getSexoEnumAttribute(){
        return Sexo::from($this->attributes['sexo'])->label();
    }
}
