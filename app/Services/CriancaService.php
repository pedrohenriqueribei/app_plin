<?php

namespace App\Services;

use App\Models\Crianca;
use App\Services\ImagemService;

class CriancaService
{
    public function criar(array $dados): Crianca
    {
        // FOTO
        if (!empty($dados['foto'])) {
            $dados['foto'] = ImagemService::saveAsWebp(
                $dados['foto'],
                'fotos_criancas'
            );
        }

        // CRIA PAI
        $crianca = Crianca::create($dados);

        return $crianca;
    }

    public function atualizar(Crianca $crianca, array $dados): Crianca
    {
        // FOTO
        if (!empty($dados['foto'])) {

            $novaFoto = ImagemService::saveAsWebp(
                $dados['foto'],
                'fotos_criancas'
            );

            if ($crianca->foto) {
                ImagemService::delete($crianca->foto);
            }

            $dados['foto'] = $novaFoto;
        }

        // UPDATE
        $crianca->update($dados);

        return $crianca;
    }

    public function deletar(Crianca $crianca): void
    {
        if ($crianca->foto) {
            ImagemService::delete($crianca->foto);
        }

        $crianca->delete();
    }
}