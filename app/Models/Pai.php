<?php

namespace App\Models;

use App\Enums\EstadoCivil;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Pai extends Authenticatable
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
        'batizado',
        'obreiro',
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

    //relacionamento com endereço
    public function endereco(){
        return $this->hasOne(Endereco::class);
    }

    public function tarefasConcluidas()
    {
        return $this->morphMany(
            DevocionalTarefaConcluida::class,
            'responsavel'
        );
    }

    public function getIdadeAttribute()
    {
        return Carbon::parse($this->data_nasc)->age;
    }

    //enum estado civil
    public function getEstadoCivilEnumAttribute()
    {
        $estado = EstadoCivil::tryFrom($this->attributes['estado_civil']);

        return $estado?->label() ?? 'Não informado';
    }

    /**
     * Set the user's password.
     *
     * @param  string  $value
     * @return void
    */
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            if (strlen($value) === 60 && str_starts_with($value, '$2y$')) {
                $this->attributes['password'] = $value;
            } else {
                $this->attributes['password'] = Hash::make($value);
            }
        }
    }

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

    /**
     * Formata o nome para "Title Case" mantendo preposições em minúsculo.
     */
    protected function nome(): Attribute
    {
         return Attribute::make(
            set: function (string $value) {
                // 1. Converte tudo para "Título" (ex: JOÃO DA SILVA -> João Da Silva)
                // O Str::title já lida com acentos corretamente.
                $nome = Str::title(mb_strtolower($value));

                // 2. Lista de preposições que devem permanecer em minúsculo
                $preposicoes = ['De', 'Da', 'Do', 'Das', 'Dos', 'E'];

                // 3. Substitui as preposições apenas quando forem palavras isoladas
                foreach ($preposicoes as $p) {
                    // Usamos regex (\b) para garantir que mude "Da" mas não mude "Daniel"
                    $nome = preg_replace("/\b{$p}\b/u", mb_strtolower($p), $nome);
                }

                return $nome;
            },
        );
    }
}
