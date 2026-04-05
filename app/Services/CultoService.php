<?php

namespace App\Services;

use App\Models\Culto;
use App\Models\Igreja;
use App\Services\ImagemService;

class CultoService
{
    /**
     * Criar um novo Culto
     */
    public function criar(array $dados, Igreja $igreja): Culto
    {
        // Vincular a igreja
        $dados['igreja_id'] = $igreja->id;

        // Verifica e armazena o banner
        if (!empty($dados['banner'])) {
            $dados['banner'] = ImagemService::saveAsWebp(
                $dados['banner'],
                'banners_cultos'
            );
        }

        return Culto::create($dados);
    }

    /**
     * Atualizar Culto
     */
    public function atualizar(Culto $culto, array $dados): Culto
    {
        // Se enviou novo banner
        if (!empty($dados['banner'])) {
            // Deleta o banner antigo, se existir
            ImagemService::delete($culto->banner);

            // Armazena o novo banner
            $dados['banner'] = ImagemService::saveAsWebp(
                $dados['banner'],
                'banners_cultos'
            );
        }

        $culto->update($dados);

        return $culto;
    }

    /**
     * Remover Culto
     */
    public function deletar(Culto $culto): bool
    {
        // Remove banner ao deletar
        if ($culto->banner) {
            ImagemService::delete($culto->banner);
        }

        return $culto->delete();
    }
}