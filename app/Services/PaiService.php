<?php

namespace App\Services;

use App\Models\Pai;
use App\Services\ImagemService;

class PaiService
{
    public function criar(array $dados): Pai
    {
        // FOTO
        if (!empty($dados['foto'])) {
            $dados['foto'] = ImagemService::saveAsWebp(
                $dados['foto'],
                'fotos_pais'
            );
        }

        // REMOVE endereco antes de criar pai
        $endereco = $dados['endereco'] ?? null;
        unset($dados['endereco']);

        // CRIA PAI
        $pai = Pai::create($dados);

        // ENDEREÇO
        if ($endereco) {
            $pai->endereco()->create($endereco);
        }

        return $pai;
    }

    public function atualizar(Pai $pai, array $dados): Pai
    {
        // FOTO
        if (!empty($dados['foto'])) {

            $novaFoto = ImagemService::saveAsWebp(
                $dados['foto'],
                'fotos_pais'
            );

            if ($pai->foto) {
                ImagemService::delete($pai->foto);
            }

            $dados['foto'] = $novaFoto;
        }

        if (empty($dados['password'])) {
            unset($dados['password']);
        }

        // ENDEREÇO
        $endereco = $dados['endereco'] ?? null;
        unset($dados['endereco']);

        // UPDATE
        $pai->update($dados);

        if ($endereco) {
            if ($pai->endereco) {
                $pai->endereco()->update($endereco);
            } else {
                $pai->endereco()->create($endereco);
            }
        }

        return $pai;
    }

    public function deletar(Pai $pai): void
    {
        if ($pai->foto) {
            ImagemService::delete($pai->foto);
        }

        $pai->delete();
    }
}