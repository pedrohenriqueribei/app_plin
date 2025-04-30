<?php

namespace App\Models;

use App\Enums\EstadoCivil;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;

class Mae extends Authenticatable
{
    //guardar registro
    use SoftDeletes;
    //serve para login/senha/reset de senha
    use Notifiable;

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
        'foto',
        'password'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    //filhos(as)
    public function filhos() {
        return $this->hasMany(Crianca::class);
    }

    public function endereco() {
        return $this->hasOne(Endereco::class);
    }

    public function getIdade()
    {
        return Carbon::parse($this->data_nasc)->age;
    }

    //enum estado civil
    public function getEstadoCivilEnumAttribute() {
        return EstadoCivil::from($this->attributes['estado_civil'])->label();
    }

    //criptografar a senha
    /**
     * Set the user's password.
     *
     * @param  string  $value
     * @return void
     */
    /*public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
    */
    
}
