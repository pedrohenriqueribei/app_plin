<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class CheckIn extends Model
{
    //tabela
    protected $table = 'check_ins';

    //atributos
    protected $fillable = [
        'crianca_id',
        'classe_id',
        'culto_id',
        'evento_id',
        'igreja_id',
        'mae_id',
        'pai_id',
        'presenca',
        'dt_presenca',
        'professor_id',
        'observacao_responsavel',
        'observacao_professor',
        'created_at',
    ];

    //criança
    public function crianca(){
        return $this->belongsTo(Crianca::class);
    }

    //mãe
    public function mae(){
        return $this->belongsTo(Mae::class);
    }

    //pai
    public function pai() {
        return $this->belongsTo(Pai::class);
    }

    //culto
    public function culto() {
        return $this->belongsTo(Culto::class);
    }

    //evento
    public function evento(){
        return $this->belongsTo(Evento::class);
    }

    //classe
    public function classe() {
        return $this->belongsTo(ClasseAluno::class);
    }

    //professor
    public function professor() {
        return $this->belongsTo(Professor::class);
    }

    //igreja
    public function igreja() {
        return $this->belongsTo(Igreja::class);
    }

    //responsavel acionado
    public function acionamentos(){
        return $this->hasMany(Chamada::class, 'checkin_id');
    }

    //presença formatada
     public function getPresencaFormatadaAttribute()
    {
        return match ($this->presenca) {
            null => 'Não registrado',
            1    => 'Presente',
            0    => 'Falta',
        };
    }

    //verifica se tem chamada em aberto
    public function temChamadaEmAberto(): bool
    {
        return $this->acionamentos()
                    ->where('atendida', '!=', true)
                    ->exists();
    }

    //formatar data
    public function getCreatedAtFormatadoAttribute()
    {
        return Carbon::parse($this->created_at)->format('d/m/Y \à\s H:i');
    }

}
