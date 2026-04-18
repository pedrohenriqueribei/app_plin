<?php

namespace App\Services;

use App\Models\DepartamentoInfantil;
use Illuminate\Support\Facades\DB;

class DepartamentoInfantilService
{
    /**
     * Criar um novo departamento infantil
     */
    public function salvar(array $dados): DepartamentoInfantil
    {
        // Verifica e armazena o logo
        if (!empty($dados['logo'])) {
            $dados['logo'] = ImagemService::saveAsWebp(
                $dados['logo'],
                'logos_departamento_infantil'
            );
        }
        return DepartamentoInfantil::create($dados);
    }

    /**
     * Atualizar um departamento infantil existente
     */
    public function atualizar(int $id, array $dados): ?DepartamentoInfantil
    {
        $departamento = DepartamentoInfantil::find($id);

        if (!$departamento) {
            return null;
        }

        // Se enviou novo logo
        if (!empty($dados['logo'])) {
            // Deleta o logo antigo, se existir
            ImagemService::delete($departamento->logo);

            // Armazena o novo logo
            $dados['logo'] = ImagemService::saveAsWebp(
                $dados['logo'],
                'logos_departamento_infantil'
            );
        }

        $departamento->update($dados);

        return $departamento;
    }

    /**
     * Deletar um departamento infantil
     */
    public function deletar(int $id): bool
    {
        $departamento = DepartamentoInfantil::find($id);

        if (!$departamento) {
            return false;
        }

        if (!empty($departamento->logo)) {
            ImagemService::delete($departamento->logo);
        }

        return $departamento->delete();
    }
}