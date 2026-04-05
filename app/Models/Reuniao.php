<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reuniao extends Model
{
    use HasFactory;
    use HasAudit;

    protected $table = 'reunioes';

    protected $fillable = [
        'igreja_id',
        'coordenador_id',
        'titulo',
        'descricao',
        'data',
        'hora_inicio',
        'hora_fim',
        'local',
        'online',
        'link_reuniao',
        'status',
        'tipo',
    ];

    protected $casts = [
        'data' => 'date',
        'hora_inicio' => 'datetime:H:i',
        'hora_fim' => 'datetime:H:i',
        'online' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    public function igreja()
    {
        return $this->belongsTo(Igreja::class);
    }

    public function coordenador()
    {
        return $this->belongsTo(Coordenador::class);
    }

    public function participantes()
    {
        return $this->hasMany(ReuniaoParticipante::class);
    }

    public function temParticipante($model)
    {
        return $this->participantes()
            ->where('participante_id', $model->id)
            ->where('participante_type', get_class($model))
            ->exists();
    }

    public function participante($model)
    {
        return $this->participantes()
            ->where('participante_id', $model->id)
            ->where('participante_type', get_class($model))
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES ÚTEIS
    |--------------------------------------------------------------------------
    */

    public function scopeAgendadas($query)
    {
        return $query->where('status', 'agendada');
    }

    public function scopeHoje($query)
    {
        return $query->whereDate('data', now()->toDateString());
    }

    public function scopeDaIgreja($query, $igrejaId)
    {
        return $query->where('igreja_id', $igrejaId);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function getDataFormatadaAttribute()
    {
        return $this->data->format('d/m/Y');
    }

    public function getHorarioCompletoAttribute()
    {
        if ($this->hora_fim) {
            return $this->hora_inicio->format('H:i') . ' às ' . $this->hora_fim->format('H:i');
        }

        return $this->hora_inicio->format('H:i');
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