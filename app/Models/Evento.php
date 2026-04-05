<?php

namespace App\Models;

use App\Enums\TipoEvento;
use App\Traits\HasAudit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    //auditoria
    use HasAudit;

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
        'taxa_inscricao',
        'dt_inicio_inscricoes',
        'dt_limite_inscricoes',
        'checkin_somente_inscritos'
    ];

    //inscrições
    public function inscricoes() {
        return $this->hasMany(Inscricao::class);
    }
    
    //relacionamento com igreja 
    public function igreja() {
        return $this->belongsTo(Igreja::class);
    }

    //relacionamento com check-ins feito neste evento
    public function checkIns() {
        return $this->hasMany(CheckIn::class);
    }

    //relacionamento com escalas de eventos
    public function escalaEventos() {
        return $this->hasMany(EscalaEvento::class);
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
        'hr_inicio' => 'datetime',
        'hr_fim'    => 'datetime',
        'dt_inicio_inscricoes'    => 'date',
        'dt_limite_inscricoes'    => 'date',
        'checkin_somente_inscritos' => 'boolean'
    ];

    //valor da taxa de inscrição formatado
    public function getTaxaInscricaoFormatadoAttribute(): ?string
    {
        return $this->taxa_inscricao !== null
            ? 'R$ ' . number_format($this->taxa_inscricao, 2, ',', '.')
            : null;
    }

    //dt_inicio_inscricoes
    public function getDtInicioInscricoesFormatadoAttribute() {
        return Carbon::parse($this->dt_inicio_inscricoes)->format('d/m/Y');
    }

    //dt_limite_inscricoes
    public function getDtLimiteInscricoesFormatadoAttribute() {
        return Carbon::parse($this->dt_limite_inscricoes)->format('d/m/Y');
    }

    //checkin_somente_inscritos
    public function getCheckinSomenteInscritosLabelAttribute(): string
    {
        return $this->checkin_somente_inscritos ? 'Somente inscritos' : 'Aberto para todos';
    }

    //equipes
    public function equipes()
    {
        return $this->hasMany(Equipe::class);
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
