<?php

namespace App\Services;

use App\Models\Coordenador;

class CoordenadorService
{
    /**
     * Criar um novo coordenador
     */
    public function criar(array $dados): Coordenador
    {
        // Upload da foto
        if (!empty($dados['foto'])) {
            $dados['foto'] = ImagemService::saveAsWebp(
                $dados['foto'],
                'fotos_coordenadores'
            );
        }

        // Remove senha vazia
        if (empty($dados['password'])) {
            unset($dados['password']);
        }

        return Coordenador::create($dados);
    }

    /**
     * Atualizar coordenador
     */
    public function atualizar(Coordenador $coordenador, array $dados): Coordenador
    {
        // Se enviou nova foto
        if (!empty($dados['foto'])) {

            // Deleta a foto antiga, se existir
            ImagemService::delete($coordenador->foto);

            // Armazena a nova foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $dados['foto'],
                'fotos_coordenadores'
            );
        }

        // Se não enviou senha, não altera
        if (empty($dados['password'])) {
            unset($dados['password']);
        }

        $coordenador->update($dados);

        return $coordenador;
    }

    /**
     * Remover coordenador
     */
    public function deletar(Coordenador $coordenador): bool
    {
        // (Opcional) remove foto ao deletar
        if ($coordenador->foto) {
            ImagemService::delete($coordenador->foto);
        }
        return $coordenador->delete();
    }
}