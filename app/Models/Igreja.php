<?php

namespace App\Models;

use App\Enums\TipoIgreja;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Igreja extends Model
{
    use HasAudit;

    //softdeletes
    use SoftDeletes;

    protected $fillable = [
        'nome',
        'telefone',
        'cnpj',
        'razao_social',
        'tipo',
        'ativo',
        'logo'
    ];

    //relacionamento com pastores
    public function pastores() {
        return $this->hasMany(Pastor::class);
    }

    //relacionamento com coordenadores
    public function coordenadores() {
        return $this->hasMany(Coordenador::class);
    }

    //professores
    public function professores() {
        return $this->hasMany(Professor::class);
    }

    //endereço
    public function endereco(){
        return $this->hasOne(Endereco::class);
    }

    public function getTipoFormatadoAttribute(){
        return TipoIgreja::from($this->attributes['tipo'])->label();
    }

    //turmas
    public function classeAlunos()
    {
        return $this->hasMany(ClasseAluno::class);
    }

    //cultos
    public function cultos() {
        return $this->hasMany(Culto::class);
    }
    
    //eventos
    public function eventos() {
        return $this->hasMany(Evento::class);
    }

    //reuniões
    public function reunioes()
    {
        return $this->hasMany(Reuniao::class);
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