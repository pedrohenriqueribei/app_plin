<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReuniaoParticipante extends Model
{
    //
    protected $table = 'reuniao_participantes';

    protected $fillable = [
        'reuniao_id',
        'participante_id',
        'participante_type',
        'status',
        'confirmado_em',
    ];

    protected $casts = [
        'confirmado_em' => 'datetime',
    ];

    public function reuniao()
    {
        return $this->belongsTo(Reuniao::class);
    }

    public function participante()
    {
        return $this->morphTo();
    }
}
