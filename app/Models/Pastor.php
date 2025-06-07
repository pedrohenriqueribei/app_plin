<?php

namespace App\Models;

use App\Enums\EstadoCivil;
use App\Enums\Sexo;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pastor extends Model
{
    //softdeletes
    use SoftDeletes;

    protected $table = 'pastores';

    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'estado_civil',
        'telefone',
        'dt_nasc',
        'dt_entrada',
        'dt_saida',
        'foto',
        'sexo',
        'igreja_id',
    ];

    //relacionamento com igreja
    public function igreja(){
        return $this->belongsTo(Igreja::class);
    }
    
    //enum Estado Civil
    public function getEstadoCivilEnumAttribute() {
        return EstadoCivil::from($this->attributes['estado_civil'])->label();
    }

    //enum Sexo
    public function getSexoEnumAttribute() {
        $sexo = $this->attributes['sexo'] ?? null;

        if (!$sexo || !in_array($sexo, array_column(Sexo::cases(), 'value'))) {
            return null; // ou 'Não informado', se preferir
        }

        return Sexo::from($sexo)->label();
    }

    //primeiro nome
    public function getPrimeiroNomeAttribute(): ?string
    {
        $nomes = explode(' ', trim($this->attributes['nome']));
        return $nomes[0] ?? null;
    }

    //último nome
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

    //data inicio formatado
    public function getDtEntradaFormatadoAttribute() {
        return Carbon::parse($this->dt_entrada)->format('d/m/Y');
    }

    //data inicio formatado
    public function getDtSaidaFormatadoAttribute() {
        return Carbon::parse($this->dt_entrada)->format('d/m/Y');
    }
}
