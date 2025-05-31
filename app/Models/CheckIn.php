<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckIn extends Model
{
    //tabela
    protected $table = 'check_ins';

    //atributos
    protected $fillable = [
        'crianca_id',
        'culto_id',
        'evento_id',
        'mae_id',
        'pai_id',
        'observacao_responsavel',
        'observacao_professor',
        'created_at',
    ];

    //criança
    public function crianca(){
        return $this->belongsTo(Crianca::class);
    }

    //mãe
    public function mae(){
        return $this->belongsTo(Mae::class);
    }

    //pai
    public function pai() {
        return $this->belongsTo(Pai::class);
    }

    //culto
    public function culto() {
        return $this->belongsTo(Culto::class);
    }

    //evento
    public function evento(){
        return $this->belongsTo(Evento::class);
    }

    //classe
    public function classe() {
        return $this->belongsTo(ClasseAluno::class);
    }
}
