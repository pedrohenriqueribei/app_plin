<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClasseAluno extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'nome',
        'descricao',
        'idade_min',
        'idade_max',
        'capacidade_min',
        'capacidade_max',
        'foto',
        'igreja_id',

    ];

    //relacionamento
    public function igreja()
    {
        return $this->belongsTo(Igreja::class);
    }

    //relacionamento
    public function professores(){
        return $this->belongsToMany(Professor::class);
    }
}
