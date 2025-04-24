<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mae extends Model
{
    //guardar registro
    use SoftDeletes;

    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'email',
        'data_nasc',
        'estado_civil',
        'membro',
        'batizada',
        'obreira',
        'lider',
        'membro_at',
        'foto'
    ];

    public function endereco() {
        return $this->hasOne(Endereco::class);
    }

    public function getIdade()
    {
        return Carbon::parse($this->data_nasc)->age;
    }

    /**
     * - Filhos()
     * - Enderecos()
     * - login
     */
}
