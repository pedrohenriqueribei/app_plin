<?php

namespace App\Services;

use App\Enums\StatusEscala;
use App\Models\Escala;
use Illuminate\Support\Facades\DB;

class EscalaCoordenadorService
{
    public function criarOuAtualizar(array $data): Escala
    {
        return DB::transaction(function () use ($data) {

            // 🔒 Lock para evitar concorrência
            $escala = Escala::where('igreja_id', $data['igreja_id'])
                ->where('dt_escala', $data['dt_escala'])
                ->where('culto_id', $data['culto_id'])
                ->where('classe_id', $data['classe_id'])
                ->lockForUpdate()
                ->first();

            if (!$escala) {
                return $this->criarNovaEscala($data);
            }

            return $this->atualizarEscalaExistente($escala, $data);
        });
    }

    private function criarNovaEscala(array $data): Escala
    {
        $professorTitular = $data['professor_id'] ?? null;
        $professorApoio = $data['professor_apoio'] ?? null;

        $data['status'] = $professorTitular
            ? StatusEscala::ESCALADO
            : StatusEscala::INICIADO;

        $data['status_apoio'] = $professorApoio
            ? StatusEscala::ESCALADO
            : StatusEscala::INICIADO;

        return Escala::create([
            'igreja_id'       => $data['igreja_id'],
            'dt_escala'       => $data['dt_escala'],
            'culto_id'        => $data['culto_id'],
            'classe_id'       => $data['classe_id'],
            'professor_id'    => $professorTitular,
            'professor_apoio' => $professorApoio,
            'status'          => $data['status'],
            'status_apoio'    => $data['status_apoio'],
        ]);
    }

    private function atualizarEscalaExistente(Escala $escala, array $data): Escala
    {
        $professorTitular = $data['professor_id'] ?? null;
        $professorApoio = $data['professor_apoio'] ?? null;

        // Atualiza professor titular
        if ($professorTitular) {

            if (
                $escala->professor_id &&
                $escala->professor_id != $professorTitular
            ) {
                throw new \Exception('Já existe um professor titular nesta escala.');
            }

            $escala->professor_id = $professorTitular;
            $escala->status = StatusEscala::ESCALADO;
        }

        // Atualiza professor apoio
        if ($professorApoio) {

            if (
                $escala->professor_apoio &&
                $escala->professor_apoio != $professorApoio
            ) {
                throw new \Exception('Já existe um professor de apoio nesta escala.');
            }

            $escala->professor_apoio = $professorApoio;
            $escala->status_apoio = StatusEscala::ESCALADO;
        }

        $escala->save();

        return $escala;
    }

    public function atualizar(Escala $escala, array $data): Escala
    {
        return DB::transaction(function () use ($escala, $data) {

            $professorTitular = $data['professor_id'] ?? null;
            $professorApoio = $data['professor_apoio'] ?? null;

            $data['status'] = $professorTitular
                ? StatusEscala::ESCALADO
                : StatusEscala::INICIADO;

            $data['status_apoio'] = $professorApoio
                ? StatusEscala::ESCALADO
                : StatusEscala::INICIADO;

            $escala->update([
                'professor_id'    => $professorTitular,
                'professor_apoio' => $professorApoio,
                'status'          => $data['status'],
                'status_apoio'    => $data['status_apoio'],
            ]);

            return $escala;
        });
    }
}