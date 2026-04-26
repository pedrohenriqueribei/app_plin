<?php

namespace App\Models;

use App\Enums\DiaSemana;
use App\Traits\HasAudit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Culto extends Model
{
    //auditoria
    use HasAudit;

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

    /**
     * Verifica se está na hora do culto
     */
    public function estaEmAndamento(): bool
    {
        $agora = Carbon::now();

        // 1. Verifica se hoje é o dia da semana configurado
        // dayOfWeek no Carbon: 0 (Domingo) até 6 (Sábado)
        if ((int)$this->dia_da_semana !== $agora->dayOfWeek) {
            return false;
        }

        // 2. Compara apenas as horas (HH:mm:ss)
        // format('H:i:s') transforma o tempo atual em string para comparar com as colunas do banco
        $horaAtual = $agora->format('H:i:s');

        return $horaAtual >= $this->hr_inicio && $horaAtual <= $this->hr_fim;
    }

    //verificar se está em horário de culto
    public function scopeAcontecendoAgora($query)
    {
        $agora = Carbon::now();
        
        return $query->where('dia_da_semana', $agora->dayOfWeek)
                    ->where('hr_inicio', '<=', $agora->format('H:i:s'))
                    ->where('hr_fim', '>=', $agora->format('H:i:s'));
    }

    //auditoria
    public function criador()
    {
        return $this->morphTo(null, 'created_by_type', 'created_by');
    }

    public function atualizador()
    {
        return $this->morphTo(null, 'updated_by_type', 'updated_by');
    }
}
