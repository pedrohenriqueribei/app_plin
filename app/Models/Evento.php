<?php

namespace App\Models;

use App\Enums\TipoEvento;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    //atributos
    protected $fillable = [
        'id',
        'nome',
        'descricao',
        'tipo_evento', //enum
        'dt_inicio',
        'dt_fim',
        'hr_inicio',
        'hr_fim',
        'banner',
        'igreja_id'
    ];

    //enum tipo de evento
    public function getTipoEventoEnumAttibute(){
        return TipoEvento::from($this->attributes['tipo_evento'])->label();
    }
    
    //relacionamento com igreja 
    public function igreja() {
        return $this->belongsTo(Igreja::class);
    }

    //relacionamento com check-ins feito neste evento
    public function checkIns() {
        return $this->hasMany(CheckIn::class);
    }

    //enum tipo evento
    public function getTipoEventoEnumAttribute() {
        return TipoEvento::from($this->attributes['tipo_evento'])->label();
    }

    
    

    // Casts para garantir que datas venham como Carbon
    protected $casts = [
        'dt_inicio' => 'datetime',
        'dt_fim'    => 'datetime',
    ];

}
