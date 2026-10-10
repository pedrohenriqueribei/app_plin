<?php

namespace App\Services;

use App\Enums\StatusPagamento;
use App\Models\ClasseAluno;
use App\Models\Inscricao;
use App\Models\Evento;
use App\Models\Crianca;
use App\Models\Igreja;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InscricaoService
{
    public function salvar(array $data, ?int $maeId = null, ?int $paiId = null, Evento $evento, Igreja $igreja): Inscricao
    {
        $crianca  = Crianca::findOrFail($data['crianca_id']);

        //verificar filiação da criança com a mãe e o pai, se fornecidos
        if ($maeId !== null && (int) $crianca->mae_id !== $maeId) {
            throw ValidationException::withMessages([
                'crianca_id' => 'A criança selecionada não pertence a esta mãe.',
            ]);
        }
        if ($paiId !== null && (int) $crianca->pai_id !== $paiId) {
            throw ValidationException::withMessages([
                'crianca_id' => 'A criança selecionada não pertence a este pai.',
            ]);
        }

        // Validação de idade
        if ($crianca->idade < $evento->idade_min || $crianca->idade > $evento->idade_max) {
            throw ValidationException::withMessages([
                'crianca_id' => 'A idade da criança não é aceita para este evento.',
            ]);
        }

        // Encontrar classe compatível
        $classe = $crianca->classeNaIgreja($igreja);

        if (!$classe) {
            throw ValidationException::withMessages([
                'classe' => 'Não há classe definida para a idade da criança.',
            ]);
        }

        // Criar inscrição
        $inscricao = new Inscricao($data);
        $inscricao->evento()->associate($evento);
        $inscricao->crianca()->associate($crianca);
        $inscricao->igreja()->associate($igreja);
        
        if ($evento->taxa_inscricao > 0) {
            $inscricao->status_pagamento = $data['status_pagamento'] ?? StatusPagamento::PENDENTE;
        } else {
            $inscricao->status_pagamento = StatusPagamento::CONCLUIDO;
        }

        if ($maeId) {
            $inscricao->mae_id = $maeId;
        }
        if ($paiId) {
            $inscricao->pai_id = $paiId;
        }

        $inscricao->classe()->associate($classe);
        $inscricao->save();

        return $inscricao;
    }

}
