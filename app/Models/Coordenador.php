<?php

namespace App\Models;

use App\Enums\EstadoCivil;
use App\Enums\Sexo;
use App\Traits\HasAudit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Coordenador extends Authenticatable
{
    //usar softdeletes
    use SoftDeletes;
    //serve para login/senha/reset de senha
    use Notifiable;
    //auditoria
    use HasAudit;

    
    //definir nome da tabela de coordenadores
    protected $table = 'coordenadores';

    //definir variaveis fillable
    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'funcao',
        'dt_nasc',
        
        'sexo',
        'telefone',
        'dt_entrada',
        'dt_saida',
        'foto',
        'password', 
        'igreja_id'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'dt_entrada' => 'date',
        'dt_saida' => 'date',
        'dt_nasc' => 'date',
        'sexo' => Sexo::class,
    ];

    public function isCoordenador(): bool
    {
        return true; 
    }

    //relacionamentos
    public function igreja() {
        return $this->belongsTo(Igreja::class);
    }

    //enum estado civil
    public function getEstadoCivilEnumAttribute() 
    {
        // Pega o valor bruto do banco
        $valor = $this->attributes['estado_civil'] ?? null;

        // tryFrom tenta converter, se não conseguir (ex: valor "0"), retorna null
        $enum = EstadoCivil::tryFrom($valor);

        // Se o enum existir, retorna o label, senão retorna um padrão
        return $enum ? $enum->label() : 'Não informado';
    }

    //primeiro nome
    public function getPrimeiroNomeAttribute(): ?string
    {
        $nomes = explode(' ', trim($this->attributes['nome']));
        return $nomes[0] ?? null;
    }

    public function getUltimoNomeAttribute(): ?string
    {
        $nomes = explode(' ', trim($this->attributes['nome']));
        $quantidadeNomes = count($nomes);
        return $quantidadeNomes > 1 ? $nomes[$quantidadeNomes - 1] : null;
    }

    //idade do coordenador
    public function getIdadeAttribute()
    {
        return Carbon::parse($this->dt_nasc)->age;
    }

    //criptografar a senha
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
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

    //perfil ativo
    public function getPerfilAtivoAttribute(): bool
    {
        return is_null($this->dt_saida) || Carbon::parse($this->dt_saida)->isFuture();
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

    //Enum Sexo
    public function getSexoEnumAttribute(){
        return $this->sexo != null ? Sexo::from($this->attributes['sexo'])->label() : ' Não informado ';
    }

    //polimorfismo (Participante)
    public function reunioes()
    {
        return $this->morphMany(ReuniaoParticipante::class, 'participante');
    }

    public function equipes()
    {
        return $this->morphMany(Integrante::class, 'integrante');
    }

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('dt_saida')
            ->orWhere('dt_saida', '>', now());
        });
    }

    /**
     * Auditoria
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            $model->created_by = auth('user_admin')->id();
        });

        static::updating(function ($model) {
            $model->updated_by = auth('coordenador')->id();
        });
    }

    public function criador()
    {
        return $this->belongsTo(UserAdmin::class, 'created_by');
    }

    public function atualizador()
    {
        return $this->belongsTo(Coordenador::class, 'updated_by');
    }
}
