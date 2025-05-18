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
