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
        /**
         * 'classe_aluno_professor': nome da tabela pivot.
         * 'classe_aluno_id': chave estrangeira para a tabela classe_aluno.
         * 'professor_id': chave estrangeira para a tabela professores.
         */
        return $this->belongsToMany(Professor::class, 'classe_aluno_professor', 'classe_aluno_id', 'professor_id');
    }

    //escalas
    public function escalas(){
        return $this->hasMany(Escala::class);
    }

    //check-ins
    public function checkins() {
        return $this->hasMany(CheckIn::class);
    }
}
