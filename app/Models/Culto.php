<?php

namespace App\Models;

use App\Enums\DiaSemana;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Culto extends Model
{
    //atributos
    protected $fillable = [
        'id',
        'nome',
        'descricao',
        'dia_da_semana',
        'hr_inicio',
        'hr_fim',
        'banner',
        'igreja_id'
    ];

    //igreja
    public function igreja(){
        return $this->belongsTo(Igreja::class);
    }

    //check-ins
    public function checkins(){
        return $this->hasMany(CheckIn::class);
    }

    //escalas do culto
    public function escalas(){
        return $this->hasMany(Escala::class);
    }

    //enum dia da semana
    public function getDiaSemanaEnumAttribute() {
        return DiaSemana::from($this->attributes['dia_da_semana'])->label();
    }

    //formatar hora início
    protected function hrInicio(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->format('H:i'),
            set: fn ($value) => Carbon::createFromFormat('H:i', $value)->format('H:i:s')
        );
    }

    //formatar hora término
    protected function hrFim(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->format('H:i'),
            set: fn ($value) => Carbon::createFromFormat('H:i', $value)->format('H:i:s')
        );
    }
}
