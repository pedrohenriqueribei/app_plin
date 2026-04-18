<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartamentoInfantil extends Model
{
    protected $table = 'departamentos_infantis';
    
    //atributos
    protected $fillable = [
        'nome',
        'nome_completo',
        'logo',
        'igreja_id'
    ];

    //igreja
    public function igreja(){
        return $this->belongsTo(Igreja::class);
    }

}
