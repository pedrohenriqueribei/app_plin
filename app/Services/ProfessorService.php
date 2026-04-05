<?php

namespace App\Services;

use App\Models\Professor;

class ProfessorService
{
    /**
     * Criar um novo Professor
     */
    public function criar(array $dados): Professor
    {
        // Upload da foto
        if (!empty($dados['foto'])) {
            $dados['foto'] = ImagemService::saveAsWebp(
                $dados['foto'],
                'fotos_professores'
            );
        }

        // Remove senha vazia
        if (empty($dados['password'])) {
            unset($dados['password']);
        }

        return Professor::create($dados);
    }

    /**
     * Atualizar Professor
     */
    public function atualizar(Professor $professor, array $dados): Professor
    {
        // Se enviou nova foto
        if (!empty($dados['foto'])) {

            // Deleta a foto antiga, se existir
            ImagemService::delete($professor->foto);

            // Armazena a nova foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $dados['foto'],
                'fotos_professores'
            );
        }

        // Se não enviou senha, não altera
        if (empty($dados['password'])) {
            unset($dados['password']);
        }

        $professor->update($dados);

        return $professor;
    }

    /**
     * Remover Professor
     */
    public function deletar(Professor $professor): bool
    {
        // (Opcional) remove foto ao deletar
        if ($professor->foto) {
            ImagemService::delete($professor->foto);
        }
        return $professor->delete();
    }

}