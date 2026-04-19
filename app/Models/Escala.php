<?php

namespace App\Models;

use App\Enums\StatusEscala;
use App\Traits\HasAudit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Escala extends Model
{
    use HasAudit;

    //
    protected $fillable = [
        'culto_id',
        'classe_id',
        'professor_id',
        'professor_apoio',
        'dt_escala',
        'status',
        'status_apoio',
        'igreja_id'
    ];

    protected $casts = [
        'dt_escala' => 'date',
        'status' => StatusEscala::class,
        'status_apoio' => StatusEscala::class,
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
        return $this->belongsTo(Professor::class, 'professor_id');
    }

    //apoio de sala
    public function apoio()
    {
        return $this->belongsTo(Professor::class, 'professor_apoio');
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

    // Verifica se a data da escala é anterior ao dia de hoje
    public function isPast(): bool
    {
        return $this->dt_escala->isPast();
    }

    // Verifica se a data da escala é posterior ao momento atual
    public function isFuture(): bool
    {
        return $this->dt_escala->isFuture();
    }

    // Se quiser verificar se é HOJE (independente do horário)
    public function isToday(): bool
    {
        return $this->dt_escala->isToday();
    }

    //escalas que o professor pode alterar
    public function podeAlterarStatus(): bool
    {
        return $this->status->isEditavel();
    }

    //escalas que o professor APOIO pode alterar
    public function podeAlterarStatusApoio(): bool
    {
        return $this->status_apoio->isEditavel();
    }

    // Escalas não confirmadas
    public function scopeNaoConfirmadas($query)
    {
        return $query->where('status', StatusEscala::NAO_CONFIRMADO);
    }

    //escalas pendentes de confirmação
    public function scopeEscalados($query)
    {
        return $query->where('status', StatusEscala::ESCALADO);
    }

    /**
     * Auditoria
     */
    public function criador()
    {
        return $this->morphTo(null, 'created_by_type', 'created_by');
    }

    public function atualizador()
    {
        return $this->morphTo(null, 'updated_by_type', 'updated_by');
    }
}
