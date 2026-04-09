<?php

namespace App\Models;

use App\Enums\EstadoCivil;
use App\Enums\Sexo;
use App\Enums\StatusEscala;
use App\Traits\HasAudit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Professor extends Authenticatable
{
    //softdeletes
    use SoftDeletes;

    //serve para login/senha/reset de senha
    use Notifiable;

    //auditoria
    use HasAudit;
    
    protected $table = 'professores';

    //atributos
    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'dt_nasc',
        'sexo',
        'estado_civil',
        'telefone',
        'dt_entrada',
        'dt_saida',
        'foto',
        'apoio',
        'password',
        'igreja_id',

    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'dt_nasc' => 'date',
        'dt_entrada' => 'date',
        'dt_saida' => 'date',
        'sexo' => Sexo::class,
        'apoio' => 'boolean',
    ];

    //relacionamento com igreja
    public function igreja() {
        return $this->belongsTo(Igreja::class);
    }

    //relacionamento com Classe de alunos
    public function classeAlunos(){
        return $this->belongsToMany(ClasseAluno::class, 'classe_aluno_professor', 'professor_id', 'classe_aluno_id')
                    ->withTimestamps(); // Isso é essencial para ativar os timestamps
    }

    //escalas do professor
    public function escalas() {
        return $this->hasMany(Escala::class);
    }

    // Escalas em que o professor é apoio
    public function escalasApoio()
    {
        return $this->hasMany(Escala::class, 'professor_apoio');
    }


    //enum
    public function getEstadoCivilEnumAttribute() 
    {
        // Pega o valor bruto do banco
        $valor = $this->attributes['estado_civil'] ?? null;

        // tryFrom tenta converter, se não conseguir (ex: valor "0"), retorna null
        $enum = EstadoCivil::tryFrom($valor);

        // Se o enum existir, retorna o label, senão retorna um padrão
        return $enum ? $enum->label() : 'Não informado';
    }

    //idade do professor
    public function getIdadeAttribute()
    {
        return Carbon::parse($this->dt_nasc)->age;
    }

    //Enum Sexo
    public function getSexoEnumAttribute(){
        return $this->sexo != null ? Sexo::from($this->attributes['sexo'])->label() : ' Não informado ';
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

    //primeiro nome
    public function getPrimeiroNomeAttribute(): ?string
    {
        $nomes = explode(' ', trim($this->attributes['nome']));
        return $nomes[0] ?? null;
    }

    //ultimo nome
    public function getUltimoNomeAttribute(): ?string {
        $nomes = explode(' ', trim($this->attributes['nome']));
        $quantidadeNomes = count($nomes);
        return $quantidadeNomes > 1 ? $nomes[$quantidadeNomes - 1] : null;
    }

    //primeiro e ultimo nome
    public function getPrimeiroUltimoNomeAttribute() : ?string {
        return $this->getPrimeiroNomeAttribute() . ' '. $this->getUltimoNomeAttribute();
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
        return Carbon::parse($this->dt_saida)->format('d/m/Y');
    }

    //nome do professor com as classes
    public function getNomeComClassesAttribute(): string
    {
        $nome = $this->nome; 

        $nomesDasClasses = $this->classeAlunos
            ->pluck('nome') 
            ->implode(', ');

        return $nomesDasClasses
            ? "$nome ({$nomesDasClasses})"
            : $nome;
    }

    //nome do professor e apoio
    public function getNomeComApoioAttribute() : string
    {
        $nome = $this->nome;
        $nomeComApoio = $this->apoio ? $nome." (Apoio)" : $nome;

        return $nomeComApoio;
    }

    //total de escalas
    public function getTotalEscalasAttribute(): int 
    {
        return $this->getTotalEscalasPositivasAttribute() + $this->getTotalFaltasAttribute();
    }

    //total de escalas positivas
    public function getTotalEscalasPositivasAttribute(): int
    {
        return $this->escalas()
            ->whereIn('status', StatusEscala::positivos())
            ->count();
    }

    //total de faltas
    public function getTotalFaltasAttribute(): int
    {
        return $this->escalas()
            ->whereIn('status', [
                StatusEscala::AUSENTE->value
            ])
            ->count();
    }

    //percentual de presença
    public function getPercentualPresencaAttribute(): float
    {
        $totalEscalas = $this->getTotalEscalasAttribute();

        $presentes = $totalEscalas - $this->getTotalFaltasAttribute();

        //verifica se o professor não tem falta, se não tiver falta a presença é 100%
        if($this->getTotalFaltasAttribute() === 0){
            return 100;
        }

        if ($totalEscalas === 0) {
            return 0;
        }

        return round(($presentes / $totalEscalas) * 100, 2);
    }

    //perfil ativo
    public function getPerfilAtivoAttribute(): bool
    {
        return is_null($this->dt_saida) || Carbon::parse($this->dt_saida)->isFuture();
    }

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('dt_saida')
            ->orWhere('dt_saida', '>', now());
        });
    }

    public function isProfessor()
    {
        return auth()->guard('professor')->check();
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

    protected function dtNasc(): Attribute
    {   
        return Attribute::make(
            get: fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('Y-m-d') : null,
        );
    }

    protected function dtEntrada(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('Y-m-d') : null,
        );
    }

    protected function dtSaida(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('Y-m-d') : null,
        );
    }

    //polimorfismo com reunião
    public function reunioes()
    {
        return $this->morphMany(ReuniaoParticipante::class, 'participante');
    }

    public function equipes()
    {
        return $this->morphMany(Integrante::class, 'integrante');
    }

    //tarefas pendentes do professor
    public function tarefasPendentes()
    {
        return $this->morphMany(Integrante::class, 'integrante')
            ->where('realizado', false);
    }

    /**
     * Auditoria
     */
    public function criador()
    {
        return $this->morphTo(null, 'created_by_type', 'created_by');
    }

    public function atualizador()
    {
        return $this->morphTo(null, 'updated_by_type', 'updated_by');
    }
}
