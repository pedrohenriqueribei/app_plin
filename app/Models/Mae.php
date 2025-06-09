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

    //check-ins
    public function checkIns(){
        return $this->hasMany(CheckIn::class)->latest();
    }

    //inscricoes
    public function inscricoes() {
        return $this->hasMany(Inscricao::class)->latest();
    }

    //endereço
    public function endereco() {
        return $this->hasOne(Endereco::class);
    }

    //idade
    public function getIdadeAttribute()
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
    public function getPrimeiroNomeAttribute(): ?string
    {
        $nomes = explode(' ', trim($this->attributes['nome']));
        return $nomes[0] ?? null;
    }

    /**
     * Get the last name of the person.
     *
     * @return string|null
     */
    public function getUltimoNomeAttribute(): ?string
    {
        $nomes = explode(' ', trim($this->attributes['nome']));
        $quantidadeNomes = count($nomes);
        return $quantidadeNomes > 1 ? $nomes[$quantidadeNomes - 1] : null;
    }

    //data inicio formatado
    public function getDtNascimentoFormatadoAttribute() {
        return Carbon::parse($this->data_nasc)->format('d/m/Y');
    }

    //membro_at
    public function getMembroAtFormatadoAttribute() {
        return Carbon::parse($this->membro_at)->format('d/m/Y');
    }

}
