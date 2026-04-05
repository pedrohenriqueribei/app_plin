<?php

namespace App\Models;

use App\Enums\StatusEscala;
use App\Traits\HasAudit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EscalaEvento extends Model
{
    use HasAudit;

    //tabela
    protected $table = 'escala_eventos';

    protected $fillable = [
        'evento_id',
        'classe_id',
        'professor_id',
        'professor_apoio',
        'igreja_id',
        'status',
        'dt_escala',
    ];

    protected $casts = [
        'status' => StatusEscala::class,
        'dt_escala' => 'date',
    ];

    //evento
    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class);
    }

    //classe
    public function classe(): BelongsTo
    {
        return $this->belongsTo(ClasseAluno::class);
    }

    //professor
    public function professor(): BelongsTo
    {
        return $this->belongsTo(Professor::class);
    }

    //igreja
    public function igreja(): BelongsTo
    {
        return $this->belongsTo(Igreja::class);
    }

    //data do evento formatado
    public function getDtEventoFormatadoAttribute(): string
    {
        return $this->dt_escala->format('d/m/Y');
    }

    //enum status
    public function getStatusLabelAttribute(): string {
        return $this->status->label();
    }

    //formatar nome e hora do evento
    public function getNomeHoraAttribute() {
        if ($this->evento) {
            return "{$this->evento->nome} - {$this->evento->hr_inicio}";
        }
        return '-';
    }

    //verifica se está dentro do horário de culto
    public function getEstaNoHorarioDoEventoAttribute(): bool
    {
         // Data e hora atuais
        $agora = Carbon::now();

        // Combina a data da escala com o horário de início e término do culto
        $inicio = Carbon::parse($this->dt_escala->format('Y-m-d') . ' ' . $this->evento->hr_inicio);
        $fim = Carbon::parse($this->dt_escala->format('Y-m-d') . ' ' . $this->evento->hr_fim);

        return $agora->between($inicio, $fim);
    }

    /**
     * Auditoria
     */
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
