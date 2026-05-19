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

    protected $appends = [
        'dt_escala_formatado',
        'status_label',
        'nome_hora'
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

    //professor apoio de sala
    public function apoio()
    {
        return $this->belongsTo(Professor::class, 'professor_apoio');
    }

    //verifica se está dentro do horário de culto
    public function estaNoHorarioDoCulto(): bool
    {
        if (!$this->culto || !$this->dt_escala) {
            return false;
        }

        $agora = Carbon::now();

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
        if (!$this->culto) {
            return '-';
        }

        return "{$this->culto->nome} - {$this->culto->hr_inicio}";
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
        return $this->status?->isEditavel() ?? false;
    }

    //escalas que o professor APOIO pode alterar
    public function podeAlterarStatusApoio(): bool
    {
        return $this->status_apoio?->isEditavel() ?? false;
    }

    // Escalas não confirmadas
    public function scopeNaoConfirmadas($query)
    {
        return $query->where('status', StatusEscala::NAO_CONFIRMADO->value);
    }

    //escalas pendentes de confirmação
    public function scopeEscalados($query)
    {
        return $query->where('status', StatusEscala::ESCALADO->value);
    }

    //escalas pendentes de confirmação apenas para professores APOIO
    public function scopeApoioEscalados($query)
    {
        return $query->where('status_apoio', StatusEscala::ESCALADO->value);
    }

    //
    // Escalas pendentes de confirmação do professor
    public function scopePendentesProfessor($query, Professor $professor)
    {
        return $query->where(function ($query) use ($professor) {

            $query->where(function ($q) use ($professor) {

                $q->where('professor_id', $professor->id)
                    ->whereIn('status', [StatusEscala::ESCALADO, StatusEscala::INICIADO]);

            })->orWhere(function ($q) use ($professor) {

                $q->where('professor_apoio', $professor->id)
                    ->whereIn('status_apoio', [StatusEscala::ESCALADO, StatusEscala::INICIADO]);

            });

        });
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

    public function temTitular(): bool
    {
        return !is_null($this->professor_id);
    }

    public function temApoio(): bool
    {
        return !is_null($this->professor_apoio);
    }

    public function estaCompleta(): bool
    {
        return $this->temTitular() && $this->temApoio();
    }
}
