<?php

namespace App\Services;

use App\Models\ParcelaInscricao;
use App\Models\ParcelamentoInscricao;
use Carbon\Carbon;

class ParcelamentoService
{
    public function gerar(
        int $inscricaoId,
        float $valorTotal,
        int $quantidadeParcelas,
        ?Carbon $primeiroVencimento = null
    ): void {
        $primeiroVencimento = $primeiroVencimento ?? now();

        // Divide o valor
        $valorBase = floor(($valorTotal / $quantidadeParcelas) * 100) / 100;

        // Ajuste de centavos
        $restante = round($valorTotal - ($valorBase * $quantidadeParcelas), 2);

        for ($i = 1; $i <= $quantidadeParcelas; $i++) {

            $valorParcela = $valorBase;

            // adiciona diferença na última parcela
            if ($i === $quantidadeParcelas) {
                $valorParcela += $restante;
            }

            ParcelaInscricao::create([
                'inscricao_id'   => $inscricaoId,
                'numero_parcela' => $i,
                'valor_parcela'  => $valorParcela,
                'dt_vencimento'  => $primeiroVencimento->copy()->addMonths($i - 1),
                'status'         => 'pendente',
            ]);
        }
    }
}