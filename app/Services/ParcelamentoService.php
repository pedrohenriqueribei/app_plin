<?php

namespace App\Services;

use App\Models\ParcelaInscricao;
use Illuminate\Http\UploadedFile;
use Carbon\Carbon;

class ParcelamentoService
{
    public function gerar(
        int $inscricaoId,
        float $valorTotal,
        int $quantidadeParcelas,
        ?Carbon $primeiroVencimento = null
    ): void {
        // Evento gratuito: não existem parcelas para gerar
        if ($quantidadeParcelas <= 0) {
            return;
        }

        $primeiroVencimento = $primeiroVencimento ?? now();

        // Divide o valor
        $valorBase = floor(($valorTotal / $quantidadeParcelas) * 100) / 100;

        // Ajuste de centavos
        $restante = round(
            $valorTotal - ($valorBase * $quantidadeParcelas),
            2
        );

        for ($i = 1; $i <= $quantidadeParcelas; $i++) {

            $valorParcela = $valorBase;

            // Adiciona diferença na última parcela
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

    /** Salvar comprovante de pagamento de parcela */
    public static function salvarComprovante(
        ParcelaInscricao $parcela,
        string $formaPagamento,
        UploadedFile $arquivo
    ): ParcelaInscricao {
        // Remove comprovante antigo se existir
        if ($parcela->comprovante) {
            ImagemService::delete($parcela->comprovante);
        }

        $caminhoComprovante = null;

        // Se for imagem → converte para WEBP
        if (in_array($arquivo->extension(), ['jpg', 'jpeg', 'png'])) {
            $caminhoComprovante = ImagemService::saveAsWebp(
                $arquivo,
                'comprovantes'
            );
        } else {
            // Se for PDF ou outro permitido → salva normal
            $caminhoComprovante = $arquivo->store('comprovantes', 'public');
        }

        // Atualiza a parcela
        $parcela->update([
            'forma_pagamento' => $formaPagamento,
            'dt_pagamento'    => now(),
            'comprovante'     => $caminhoComprovante,
            'status'          => 'aguardando_confirmacao',
        ]);

        return $parcela;
    }

}