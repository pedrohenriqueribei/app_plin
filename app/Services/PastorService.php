<?php

namespace App\Services;

use App\Models\Pastor;

class PastorService
{
    /**
     * Criar um novo Pastor
     */
    public function criar(array $dados): Pastor
    {
        // Upload da foto
        if (!empty($dados['foto'])) {
            $dados['foto'] = ImagemService::saveAsWebp(
                $dados['foto'],
                'fotos_pastores'
            );
        }

        // Remove senha vazia
        if (empty($dados['password'])) {
            unset($dados['password']);
        }

        return Pastor::create($dados);
    }

    /**
     * Atualizar Pastor
     */
    public function atualizar(Pastor $pastor, array $dados): Pastor
    {
        // Se enviou nova foto
        if (!empty($dados['foto'])) {

            // Deleta a foto antiga, se existir
            ImagemService::delete($pastor->foto);

            // Armazena a nova foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $dados['foto'],
                'fotos_pastores'
            );
        }

        // Se não enviou senha, não altera
        if (empty($dados['password'])) {
            unset($dados['password']);
        }

        $pastor->update($dados);

        return $pastor;
    }

    /**
     * Remover Pastor
     */
    public function deletar(Pastor $pastor): bool
    {
        // (Opcional) remove foto ao deletar
        if ($pastor->foto) {
            ImagemService::delete($pastor->foto);
        }
        return $pastor->delete();
    }

}