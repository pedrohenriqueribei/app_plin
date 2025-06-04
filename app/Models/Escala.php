<?php

namespace App\Models;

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
        'dt_escala' => 'date'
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
        $hoje = Carbon::today();
        $agora = Carbon::now();

        // Garante que dt_escala é uma instância de Carbon
        if (!$this->dt_escala instanceof Carbon) {
            $this->dt_escala = Carbon::parse($this->dt_escala);
        }

        // Verifica se é o dia certo
        if (!$this->dt_escala->isSameDay($hoje)) {
            return false;
        }

        // Pega horários
        $horaInicio = Carbon::createFromFormat('H:i:s', $this->culto->hr_inicio);
        $horaFim = Carbon::createFromFormat('H:i:s', $this->culto->hr_fim);

        // Combina com a data da escala
        $inicio = $this->dt_escala->copy()->setTimeFrom($horaInicio);
        $fim = $this->dt_escala->copy()->setTimeFrom($horaFim);

        return $agora->between($inicio, $fim);
    }


}
