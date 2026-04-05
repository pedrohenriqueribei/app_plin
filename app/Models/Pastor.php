<?php

namespace App\Models;

use App\Enums\EstadoCivil;
use App\Enums\Sexo;
use App\Traits\HasAudit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Pastor extends Model
{
    use HasAudit;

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
        'password'
    ];

    protected $casts = [
        'dt_nasc' => 'date',
        'dt_entrada' => 'date',
        'dt_saida' => 'date',
        'sexo' => Sexo::class,
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    //relacionamento com igreja
    public function igreja(){
        return $this->belongsTo(Igreja::class);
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
    
    //enum Estado Civil
    public function getEstadoCivilEnumAttribute() 
    {
        $estado = EstadoCivil::tryFrom($this->attributes['estado_civil']);

        return $estado?->label() ?? 'Não informado';
    }

    public function getSexoValueAttribute(): ?string
    {
        return $this->sexo?->value;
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

    /**
     * Auditoria
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            $model->created_by = auth('coordenador')->id();
        });

        static::updating(function ($model) {
            $model->updated_by = auth('coordenador')->id();
        });
    }

    public function criador()
    {
        return $this->belongsTo(Coordenador::class, 'created_by');
    }

    public function atualizador()
    {
        return $this->belongsTo(Coordenador::class, 'updated_by');
    }
}
