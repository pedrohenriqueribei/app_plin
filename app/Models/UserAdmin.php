<?php

namespace App\Models;

use App\Enums\EstadoCivil;
use App\Enums\Funcao;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;

class UserAdmin extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    //
    protected $fillable = [
        'nome',
        'funcao',
        'email',
        'cpf',
        'estado_civil',
        'telefone',
        'dt_nasc',
        'dt_ativacao',
        'dt_desativacao',
        'foto',
        'password'
    ];

    //
    protected $hidden = [
        'password',
        'remember_token',
    ];

    //enum estado civil
    public function getEstadoCivilEnumAttribute() 
    {
        $estado = EstadoCivil::tryFrom($this->attributes['estado_civil']);

        return $estado?->label() ?? 'Não informado';
    }

    //enum funcao
    public function getFuncaoEnumAttribute() {
        return Funcao::from($this->attributes['funcao'])->label();
    }

    /**
     * Set the user's password.
     *
     * @param  string  $value
     * @return void
    */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    /**
     * Get the first name of the person.
     *
     * @return string|null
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

    //data nascimento formatada
    public function getDtNascimentoFormatadoAttribute() {
        return Carbon::parse($this->dt_nasc)->format('d/m/Y');
    }

    //dt_ativacao
    public function getDtAtivacaoFormatadoAttribute() {
        return Carbon::parse($this->dt_ativacao)->format('d/m/Y H:i');
    }

    //dt_desativacao
    public function getDtDesativacaoFormatadoAttribute() {
        return Carbon::parse($this->dt_desativacao)->format('d/m/Y H:i');
    }
}
