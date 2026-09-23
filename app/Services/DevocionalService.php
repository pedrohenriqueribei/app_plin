<?php

namespace App\Services;

use App\Models\Coordenador;
use App\Models\Devocional;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class DevocionalService
{
    /**
     * Cria um novo devocional com tarefas.
     */
    public function store(array $data, Coordenador $coordenador): Devocional
    {
        return DB::transaction(function () use ($data, $coordenador) {

            $devocional = Devocional::create([
                'titulo'            => $data['titulo'],
                'descricao'         => $data['descricao'] ?? null,
                'data_inicio'       => $data['data_inicio'],
                'data_fim'          => $data['data_fim'] ?? null,
                'status_devocional' => $data['status_devocional'] ?? null,
                'igreja_id'         => $coordenador->igreja_id,

                'created_by_type'   => $coordenador::class,
                'created_by_id'     => $coordenador->id,

                'updated_by_type'   => $coordenador::class,
                'updated_by_id'     => $coordenador->id,
            ]);

            foreach (($data['tarefas'] ?? []) as $index => $tarefaData) {

                $imagemPath = null;

                if (isset($tarefaData['imagem']) && $tarefaData['imagem'] instanceof UploadedFile) {
                    $imagemPath = ImagemService::saveAsWebp(
                        file: $tarefaData['imagem'],
                        folder: 'devocionais/tarefas',
                        width: 800,
                        quality: 75
                    );
                }

                $devocional->tarefas()->create([
                    'titulo'           => $tarefaData['titulo'],
                    'ordem'            => $index + 1,
                    'imagem'           => $imagemPath,
                    'dia_semana'       => $tarefaData['dia_semana'] ?? null,
                    'sugestao_leitura' => $tarefaData['sugestao_leitura'] ?? null,
                    'video_texto'      => $tarefaData['video_texto'] ?? null,
                    'video_url'        => $tarefaData['video_url'] ?? null,
                ]);
            }

            return $devocional->load('tarefas');
        });
    }

    /**
     * Atualiza um devocional.
     */
    public function update(Devocional $devocional, array $data, Coordenador $coordenador): Devocional
    {
        return DB::transaction(function () use ($devocional, $data, $coordenador) {

            /*
            |--------------------------------------------------------------------------
            | DEVOCIONAL
            |--------------------------------------------------------------------------
            */
            $devocional->update([
                'titulo'            => $data['titulo'],
                'descricao'         => $data['descricao'] ?? null,
                'data_inicio'       => $data['data_inicio'],
                'data_fim'          => $data['data_fim'] ?? null,
                'status_devocional' => $data['status_devocional'] ?? $devocional->status_devocional,

                'updated_by_type'   => $coordenador::class,
                'updated_by_id'     => $coordenador->id,
            ]);

            /*
            |--------------------------------------------------------------------------
            | MANIPULAÇÃO INTELIGENTE DAS TAREFAS
            |--------------------------------------------------------------------------
            */
            $tarefasRecebidas = $data['tarefas'] ?? [];
            $idsManter = [];

            foreach ($tarefasRecebidas as $index => $tarefaData) {
                $tarefaId = $tarefaData['id'] ?? null;
                $tarefaExistente = $tarefaId ? $devocional->tarefas()->find($tarefaId) : null;

                $imagemPath = $tarefaExistente?->imagem;

                // Se enviou uma nova imagem em upload
                if (isset($tarefaData['imagem']) && $tarefaData['imagem'] instanceof UploadedFile) {
                    // Apaga a imagem antiga se existir
                    if ($tarefaExistente?->imagem) {
                        ImagemService::delete($tarefaExistente->imagem);
                    }

                    $imagemPath = ImagemService::saveAsWebp(
                        file: $tarefaData['imagem'],
                        folder: 'devocionais/tarefas',
                        width: 800,
                        quality: 75
                    );
                }

                $payloadTarefa = [
                    'titulo'           => $tarefaData['titulo'],
                    'ordem'            => $index + 1,
                    'imagem'           => $imagemPath,
                    'dia_semana'       => $tarefaData['dia_semana'] ?? null,
                    'sugestao_leitura' => $tarefaData['sugestao_leitura'] ?? null,
                    'video_texto'      => $tarefaData['video_texto'] ?? null,
                    'video_url'        => $tarefaData['video_url'] ?? null,
                ];

                if ($tarefaExistente) {
                    $tarefaExistente->update($payloadTarefa);
                    $idsManter[] = $tarefaExistente->id;
                } else {
                    $novaTarefa = $devocional->tarefas()->create($payloadTarefa);
                    $idsManter[] = $novaTarefa->id;
                }
            }

            // Remove apenas as tarefas que foram de fato excluídas no formulário
            $tarefasParaRemover = $devocional->tarefas()->whereNotIn('id', $idsManter)->get();

            foreach ($tarefasParaRemover as $tarefa) {
                if ($tarefa->imagem) {
                    ImagemService::delete($tarefa->imagem);
                }
                $tarefa->delete();
            }

            return $devocional->load('tarefas');
        });
    }

    /**
     * Remove um devocional.
     */
    public function destroy(Devocional $devocional): void
    {
        DB::transaction(function () use ($devocional) {

            foreach ($devocional->tarefas as $tarefa) {
                if ($tarefa->imagem) {
                    ImagemService::delete($tarefa->imagem);
                }
            }

            $devocional->delete();
        });
    }
}