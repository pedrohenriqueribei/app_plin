<?php

namespace App\Services;

use App\Models\Igreja;

class IgrejaService
{
    /**
     * Criar um novo Igreja
     */
    public function criar(array $dados): Igreja
    {
        // Upload da foto
        if (!empty($dados['logo'])) {
            $dados['logo'] = ImagemService::saveAsWebp(
                $dados['logo'],
                'images_igreja'
            );
        }

        return Igreja::create($dados);
    }
}