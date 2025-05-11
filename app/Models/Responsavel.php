<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Responsavel extends Authenticatable
{
    use Notifiable, SoftDeletes;

    //definir nome da tabela
    protected $table = 'responsaveis_legais';

    //guard
    protected $guard = 'responsavel';

    //atributos
    protected $fillable = [ 
        'nome', 
        'email', 
        'telefone', 
        'password', 
        'tipo' //mãe /pai /tutor
    ];

    //atributos ocultos
    protected $hidden = ['password', 'remember_token'];

    /**
     * As crianças associadas a este responsável.
     */
    public function criancas()
    {
        return $this->belongsToMany(Crianca::class, 'crianca_responsavel')
                    ->withTimestamps();
    }

    /**
     * Check-ins feitos por este responsável.
     */
    public function checkIns()
    {
        return $this->hasMany(CheckIn::class, 'realizado_por_id');
    }

}
