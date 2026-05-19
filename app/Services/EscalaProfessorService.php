<?php

namespace App\Services;

use App\Enums\StatusEscala;
use App\Models\Escala;
use App\Models\Professor;
use Illuminate\Support\Facades\DB;

class EscalaProfessorService
{
    public function criarOuAtualizar(array $data, Professor $professor): Escala
    {
        return DB::transaction(function () use ($data, $professor) {

            // 🔒 Lock para evitar concorrência
            $escala = Escala::where('igreja_id', $data['igreja_id'])
                ->where('dt_escala', $data['dt_escala'])
                ->where('culto_id', $data['culto_id'])
                ->where('classe_id', $data['classe_id'])
                ->lockForUpdate()
                ->first();

            if (!$escala) {
                return $this->criarNovaEscala($data, $professor);
            }

            return $this->atualizarEscalaExistente($escala, $professor);
        });
    }

    private function criarNovaEscala(array $data, Professor $professor): Escala
    {
        if ($professor->apoio) {
            $data['professor_id'] = null;
            $data['professor_apoio'] = $professor->id;
            $data['status_apoio'] = StatusEscala::ESCALADO;
            $data['status'] = StatusEscala::INICIADO;
        } else {
            $data['professor_id'] = $professor->id;
            $data['professor_apoio'] = null;
            $data['status_apoio'] = StatusEscala::INICIADO;
            $data['status'] = StatusEscala::ESCALADO;
        }

        return Escala::create($data);
    }

    private function atualizarEscalaExistente(Escala $escala, Professor $professor): Escala
    {
        if ($professor->apoio) {

            if ($escala->professor_apoio) {
                throw new \Exception('Já existe um professor de apoio nesta escala.');
            }

            $escala->update([
                'professor_apoio' => $professor->id,
                'status_apoio' => StatusEscala::ESCALADO
            ]);

        } else {

            if ($escala->professor_id) {
                throw new \Exception('Já existe um professor titular nesta escala.');
            }

            $escala->update([
                'professor_id' => $professor->id,
                'status' => StatusEscala::ESCALADO
            ]);
        }

        return $escala;
    }
}