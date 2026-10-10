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
        // Identifica a criança que será inscrita.
        $crianca = Crianca::findOrFail($data['crianca_id']);

        // Identifica o responsável autenticado.
        $mae = auth('mae')->user();
        $pai = auth('pai')->user();

        // Garante que exista um responsável autenticado.
        if (!$mae && !$pai) {
            throw ValidationException::withMessages([
                'crianca_id' => 'Você precisa estar autenticado como responsável para realizar a inscrição.',
            ]);
        }

        // Se a mãe estiver autenticada, verifica a filiação.
        if ($mae && (int) $crianca->mae_id !== (int) $mae->id) {
            throw ValidationException::withMessages([
                'crianca_id' => 'Você não tem permissão para inscrever esta criança.',
            ]);
        }

        // Se o pai estiver autenticado, verifica a filiação.
        if ($pai && (int) $crianca->pai_id !== (int) $pai->id) {
            throw ValidationException::withMessages([
                'crianca_id' => 'Você não tem permissão para inscrever esta criança.',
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
