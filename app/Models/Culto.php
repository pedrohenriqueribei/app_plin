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

    //verificar se está em horário de culto
    public function estaEmAndamento()
    {
        $agora = Carbon::now();

        // Verifica se o dia da semana bate
        // (0 = domingo, 1 = segunda, ..., 6 = sábado)
        if ($this->dia_da_semana != $agora->dayOfWeek) {
            return false;
        }

        // Converte os horários do banco para objetos Carbon
        $inicio = Carbon::createFromTimeString($this->hr_inicio);
        $fim = Carbon::createFromTimeString($this->hr_fim);

        // Ajusta data para hoje (pra comparar corretamente)
        $inicio->setDate($agora->year, $agora->month, $agora->day);
        $fim->setDate($agora->year, $agora->month, $agora->day);

        return $agora->between($inicio, $fim);
    }

    //auditoria
    protected static function booted()
    {
        static::creating(function ($model) {
            $model->created_by = auth('coordenador')->id();
        });

        static::updating(function ($model) {
            $model->updated_by = auth('coordenador')->id();
        });
    }

    public function criador()
    {
        return $this->belongsTo(Coordenador::class, 'created_by');
    }

    public function atualizador()
    {
        return $this->belongsTo(Coordenador::class, 'updated_by');
    }
}
