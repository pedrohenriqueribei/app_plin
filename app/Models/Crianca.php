<?php

namespace App\Models;

use App\Enums\Sexo;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Crianca extends Model
{
    /**
     * Uma criança precisa ter
     * - Pai()
     * - Mãe()
     * - E/ou ResponsavelLegal()
     * - Idade()
     * - Classe()
     * - foto
     * - medidas()
     */
    //guardar registro
    use SoftDeletes;
    
    protected $fillable = [
        'nome',
        'data_nasc',
        'sexo',
        'membro',
        'alergias',
        'restricao_alimentar',
        'pne',
        'medicamentos',
        'foto',
        'autoriza_imagem',
        'termo_responsabilidade'
    ];

    protected $casts = [
        'data_nasc' => 'date',
        'sexo' => Sexo::class,
        'autoriza_imagem' => 'boolean',
        'termo_responsabilidade' => 'boolean',
        'membro' => 'boolean',
        'pne' => 'boolean',
        'checkins_max_created_at' => 'datetime',
    ];

    //mãe da criança
    public function mae(){
        return $this->belongsTo(Mae::class, 'mae_id');
    }

    //pai da criança
    public function pai() {
        return $this->belongsTo(Pai::class, 'pai_id');
    }

    //check-ins feitos da criança
    public function checkIns() {
        return $this->hasMany(CheckIn::class)->orderBy('created_at', 'desc');
    }

    //Responsáveis vinculados a criança
    public function responsaveis(){
        return $this->belongsToMany(Responsavel::class, 'crianca_responsavel')
            ->withTimestamps();
    }

    /**
     * Classe (turma) que a criança pertence
    */
    public function classe() {
        return $this->belongsTo(ClasseAluno::class, 'classe_aluno_id');
    }

    /**
     * Classe da criança pela idade (na igreja)
     */
    public function classeNaIgreja(Igreja $igreja)
    {
        return ClasseAluno::where('idade_min', '<=', $this->idade)
            ->where('idade_max', '>=', $this->idade)
            ->where('igreja_id', $igreja->id)
            ->first();
    }

    /**
     * Tarefas concluídas da criança
     */
    public function tarefasConcluidas()
    {
        return $this->hasMany(DevocionalTarefaConcluida::class);
    }


    //gerar a idade 
    public function getIdadeAttribute()
    {
        return Carbon::parse($this->data_nasc)->age;
    }

    public function getIdadeLabelAttribute(): string
    {
        $dataNasc = Carbon::parse($this->data_nasc);
        $hoje = Carbon::now();

        $anos = (int) $dataNasc->diffInYears($hoje);

        if ($anos < 1) {
            $meses = (int) $dataNasc->diffInMonths($hoje);
            return $meses . ' ' . ($meses === 1 ? 'mês' : 'meses');
        }

        return $anos . ' ' . ($anos === 1 ? 'ano' : 'anos');
    }

    //Enum Sexo
    public function getSexoEnumAttribute(){
        return Sexo::from($this->attributes['sexo'])->label();
    }

    public function getSexoValueAttribute()
    {
        return $this->sexo?->value;
    }

    //data do último check-in
    public function ultimoCheckin()
    {
        return $this->hasOne(Checkin::class)->latestOfMany();
    }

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

    //filtro para verificar alergias reais
    public function hasAlergiaReal(): bool
    {
        $alergia = strtolower(trim($this->alergias));

        return $alergia !== null &&
            $alergia !== '' &&
            !in_array($alergia, ['não', 'nao', 'nenhum', 'nenhuma', 'Nenhuma', 'teste', 'n/a', 'sem alergia']);
    }

    //filtro para verificar restrições alimentares reais
    public function hasRestricaoAlimentarReal(): bool
    {
        $restricao_alimentar = strtolower(trim($this->restricao_alimentar));

        return $restricao_alimentar !== null &&
            $restricao_alimentar !== '' &&
            !in_array($restricao_alimentar, ['não', 'nao', 'nenhum', 'nenhuma', 'Nenhuma','teste', 'Não', 'n/a', ' ', 'sem restrição alimentar']);
    }

    //filtro para verificar PNE reais
    public function hasPneReal(): bool
    {
        return (bool) $this->pne === true;
    }

    //filtro para verificar medicadas reais
    public function hasMedicadasReal(): bool
    {
        $medicamentos = strtolower(trim($this->medicamentos));

        return $medicamentos !== null &&
            $medicamentos !== '' &&
            !in_array($medicamentos, ['não', 'nao', 'nenhum', 'nenhuma', 'teste', ' ', 'n/a', 'sem medicamentos']);
    }

    //data nascimento formatada
    public function getDtNascimentoFormatadoAttribute() {
        return Carbon::parse($this->data_nasc)->format('d/m/Y');
    }

    /** Frequência */
    public function getFrequenciaAttribute()
    {
        $totalCheckins = $this->checkIns()->count();

        if ($totalCheckins === 0) {
            return 0; // evita divisão por zero
        }

        $presencas = $this->checkIns()->where('presenca', 1)->count();

        // retorna a frequência como porcentagem inteira
        return round(($presencas / $totalCheckins) * 100);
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
