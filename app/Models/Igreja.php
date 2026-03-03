<?php

namespace App\Models;

use App\Enums\TipoIgreja;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Igreja extends Model
{
    //softdeletes
    use SoftDeletes;

    protected $fillable = [
        'nome',
        'telefone',
        'cnpj',
        'razao_social',
        'tipo',
        'ativo',
        'logo'
    ];

    //relacionamento com pastores
    public function pastores() {
        return $this->hasMany(Pastor::class);
    }

    //relacionamento com coordenadores
    public function coordenadores() {
        return $this->hasMany(Coordenador::class);
    }

    //professores
    public function professores() {
        return $this->hasMany(Professor::class);
    }

    //endereço
    public function endereco(){
        return $this->hasOne(Endereco::class);
    }

    public function getTipoFormatadoAttribute(){
        return TipoIgreja::from($this->attributes['tipo'])->label();
    }

    //turmas
    public function classeAlunos()
    {
        return $this->hasMany(ClasseAluno::class);
    }

    //cultos
    public function cultos() {
        return $this->hasMany(Culto::class);
    }
    
    //eventos
    public function eventos() {
        return $this->hasMany(Evento::class);
    }

    //reuniões
    public function reunioes()
    {
        return $this->hasMany(Reuniao::class);
    }
    
}