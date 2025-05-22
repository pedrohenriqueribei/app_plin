<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Escala extends Model
{
    //
    protected $fillable = [
        'culto_id',
        'classe_id',
        'professor_id',
        'dt_escala',
        'presenca',
        'igreja_id'
    ];

    protected $casts = [
        'dt_escala' => 'date'
    ];

    //data formatado
    public function getDtEscalaFormatadoAttribute()
    {
        return $this->dt_escala ? $this->dt_escala->format('d/m/Y') : null;
    }

    //formatar presença
    public function getPresencaFormatadoAttribute() {
        return $this->presenca == 1 ? 'Presente' : 'Falta';
    }

    //relacionamento com culto
    public function culto(){
        return $this->belongsTo(Culto::class);
    }

    //relacionamento com classe
    public function classe(){
        return $this->belongsTo(ClasseAluno::class);
    }

    //relacionamento com professor
    public function professor() {
        return $this->belongsTo(Professor::class);
    }

}
