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
        'igreja_id',
        'valor_inscricao'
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

    //data inicio formatado
    public function getDtInicioFormatadoAttribute()
    {
        return Carbon::parse($this->dt_inicio)->format('d/m/Y');
    }

    //data termino formatado
    public function getDtFimFormatadoAttribute()
    {
        return Carbon::parse($this->dt_fim)->format('d/m/Y');
    }

    //hora inicio formatado
    public function getHoraInicioFormatadoAttribute(){
        return Carbon::parse($this->hr_inicio)->format('H:i');
    }
    
    //hora fim formatado
    public function getHoraFimFormatadoAttribute(){
        return Carbon::parse($this->hr_fim)->format('H:i');
    }
    

    // Casts para garantir que datas venham como Carbon
    protected $casts = [
        'dt_inicio' => 'date',
        'dt_fim'    => 'date',
        
    ];

    //valor da taxa de inscrição formatado
    public function getValorInscricaoFormatadoAttribute(): ?string
    {
        return $this->valor_inscricao !== null
            ? 'R$ ' . number_format($this->valor_inscricao, 2, ',', '.')
            : null;
    }

}
