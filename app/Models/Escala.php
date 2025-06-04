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
        // Garante que os horários existem
        if (!$this->culto || !$this->culto->hr_inicio || !$this->culto->hr_fim || !$this->dt_escala) {
            return false;
        }

        try {
            $dataEscala = Carbon::parse($this->dt_escala)->format('Y-m-d');
            $hoje = Carbon::now()->format('Y-m-d');

            // Verifica se é a mesma data
            if ($dataEscala !== $hoje) {
                return false;
            }

            // Hora atual
            $horaAtual = Carbon::now();

            // Monta as horas de início e fim do culto
            $horaInicio = Carbon::createFromFormat('H:i:s', $this->culto->hr_inicio);
            $horaFim = Carbon::createFromFormat('H:i:s', $this->culto->hr_fim);

            return $horaAtual->between($horaInicio, $horaFim);
        } catch (\Exception $e) {
            // Se falhar ao converter qualquer data, retorna false
            return false;
        }
    }


}
