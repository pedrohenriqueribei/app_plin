<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chamada extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'crianca_id',
        'professor_id',
        'checkin_id',
        'propagada',
        'dt_propagacao',
        'atendida',
        'dt_atendimento',
        'motivo',
        'decisao_responsavel',
        'igreja_id',
    ];

    protected $casts = [
        'propagada' => 'boolean',
    ];

    //crianca
    public function crianca() {
        return $this->belongsTo(Crianca::class);
    }

    //check-in
    public function checkin() {
        return $this->belongsTo(CheckIn::class, 'checkin_id');
    }

    //professor
    public function professor() {
        return $this->belongsTo(Professor::class);
    }

    //igreja
    public function igreja() {
        return $this->belongsTo(Igreja::class);
    }


    //* SCOPES
    
    public function scopePendentes($query)
    {
        return $query->where('propagada', false);
    }

    public function scopeRealizados($query)
    {
        return $query->where('propagada', true);
    }

    public function scopeHoje($query)
    {
        return $query->whereDate('created_at', today());
    }


}
