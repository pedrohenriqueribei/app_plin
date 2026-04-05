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
        // Upload da logo
        if (!empty($dados['logo'])) {
            $dados['logo'] = ImagemService::saveAsWebp(
                $dados['logo'],
                'images_igreja'
            );
        }

        $endereco = $dados['endereco'] ?? null;
        unset($dados['endereco']);

        $igreja = Igreja::create($dados);

        if ($endereco) {
            $igreja->endereco()->create($endereco);
        }

        return $igreja;
    }


    /**
     * Atualizar Igreja
     */
    public function atualizar(Igreja $igreja, array $dados): Igreja
    {
        // Se enviou nova logo
        if (!empty($dados['logo'])) {

            // Deleta a logo antiga, se existir
            ImagemService::delete($igreja->logo);

            // Armazena a nova logo
            $dados['logo'] = ImagemService::saveAsWebp(
                $dados['logo'],
                'images_igreja'
            );
        }

        // Captura o endereço, se vier no request
        $endereco = $dados['endereco'] ?? null;
        unset($dados['endereco']);

        $igreja->update($dados);

        // Se veio endereço no request
        if ($endereco) {
            if ($igreja->endereco) {
                // Atualiza o endereço existente
                $igreja->endereco()->update($endereco);
            } else {
                // Cria um novo endereço
                $igreja->endereco()->create($endereco);
            }
        }

        return $igreja;
    }

    /**
     * Remover Igreja
     */
    public function deletar(Igreja $igreja): bool
    {
        // (Opcional) remove logo ao deletar
        if ($igreja->logo) {
            ImagemService::delete($igreja->logo);
        }
        return $igreja->delete();
    }
}