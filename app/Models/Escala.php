<?php

namespace App\Models;

use App\Enums\StatusEscala;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Escala extends Model
{
    //
    protected $fillable = [
        'culto_id',
        'classe_id',
        'professor_id',
        'dt_escala',
        'status',
        'igreja_id'
    ];

    protected $casts = [
        'dt_escala' => 'date',
        'status' => StatusEscala::class,
    ];

    //data formatado
    public function getDtEscalaFormatadoAttribute()
    {
        return $this->dt_escala ? $this->dt_escala->format('d/m/Y') : null;
    }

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

    //verifica se está dentro do horário de culto
    public function estaNoHorarioDoCulto(): bool
    {
         // Data e hora atuais
        $agora = Carbon::now();

        // Combina a data da escala com o horário de início e término do culto
        $inicio = Carbon::parse($this->dt_escala->format('Y-m-d') . ' ' . $this->culto->hr_inicio);
        $fim = Carbon::parse($this->dt_escala->format('Y-m-d') . ' ' . $this->culto->hr_fim);

        return $agora->between($inicio, $fim);
    }

    //enum status
    public function getStatusLabelAttribute(): string {
        return $this->status?->label() ?? 'Desconhecido';
    }

    //formatar nome e hora
    public function getNomeHoraAttribute()
    {
        if ($this->culto) {
            return "{$this->culto->nome} - {$this->culto->hr_inicio}";
        }

        return '-';
    }

}
