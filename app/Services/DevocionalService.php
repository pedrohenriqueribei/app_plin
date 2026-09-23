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

            /*
            |--------------------------------------------------------------------------
            | DEVOCIONAL
            |--------------------------------------------------------------------------
            */

            $devocional = Devocional::create([
                'titulo' => $data['titulo'],
                'descricao' => $data['descricao'] ?? null,
                'data_inicio' => $data['data_inicio'],
                'data_fim' => $data['data_fim'] ?? null,
                'status_devocional' => $data['status_devocional'] ?? null,
                'igreja_id' => $coordenador->igreja_id,

                'created_by_type' => $coordenador::class,
                'created_by_id' => $coordenador->id,

                'updated_by_type' => $coordenador::class,
                'updated_by_id' => $coordenador->id,
            ]);

            /*
            |--------------------------------------------------------------------------
            | TAREFAS
            |--------------------------------------------------------------------------
            */

            foreach (($data['tarefas'] ?? []) as $index => $tarefaData) {

                $imagemPath = null;

                if (
                    isset($tarefaData['imagem']) &&
                    $tarefaData['imagem'] instanceof UploadedFile
                ) {

                    $imagemPath = ImagemService::saveAsWebp(
                        file: $tarefaData['imagem'],
                        folder: 'devocionais/tarefas',
                        width: 800,
                        quality: 75
                    );
                }

                $devocional->tarefas()->create([
                    'titulo' => $tarefaData['titulo'],
                    'ordem' => $index + 1,
                    'imagem' => $imagemPath,
                    'dia_semana' => $tarefaData['dia_semana'] ?? null,
                    'sugestao_leitura' =>
                        $tarefaData['sugestao_leitura'] ?? null,
                    'video_texto' => $tarefaData['video_texto'] ?? null,
                    'video_url' => $tarefaData['video_url'] ?? null,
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
                'titulo' => $data['titulo'],
                'descricao' => $data['descricao'] ?? null,
                'data_inicio' => $data['data_inicio'],
                'data_fim' => $data['data_fim'] ?? null,

                'updated_by_type' => $coordenador::class,
                'updated_by_id' => $coordenador->id,
            ]);

            /*
            |--------------------------------------------------------------------------
            | REMOVE TAREFAS ANTIGAS
            |--------------------------------------------------------------------------
            */

            foreach ($devocional->tarefas as $tarefa) {

                if ($tarefa->imagem) {
                    ImagemService::delete($tarefa->imagem);
                }
            }

            $devocional->tarefas()->delete();

            /*
            |--------------------------------------------------------------------------
            | RECRIA TAREFAS
            |--------------------------------------------------------------------------
            */

            foreach (($data['tarefas'] ?? []) as $index => $tarefaData) {

                $imagemPath = null;

                if (
                    isset($tarefaData['imagem']) &&
                    $tarefaData['imagem'] instanceof UploadedFile
                ) {

                    $imagemPath = ImagemService::saveAsWebp(
                        file: $tarefaData['imagem'],
                        folder: 'devocionais/tarefas',
                        width: 800,
                        quality: 75
                    );
                }

                $devocional->tarefas()->create([
                    'titulo' => $tarefaData['titulo'],
                    'ordem' => $index + 1,
                    'imagem' => $imagemPath,
                    'dia_semana' => $tarefaData['dia_semana'] ?? null,
                    'sugestao_leitura' =>
                        $tarefaData['sugestao_leitura'] ?? null,
                ]);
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