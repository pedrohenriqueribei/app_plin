<?php

namespace App\Http\Controllers;

use App\Models\Chamada;
use Illuminate\Http\Request;

class ChamadaController extends Controller
{
    //exibir painel de chamadas pela equipe de mídia da igreja
    public function index () {
        $chamadas = Chamada::with(['crianca', 'professor', 'checkin'])
            ->where('atendida', false)
            ->latest()
            ->get();

        return view ('painel.midia', compact('chamadas'));
    }

    public function store (Request $request) {
        $request->validate([
            'crianca_id' => ['required', 'exists:criancas,id'],
            'professor_id' => ['required', 'exists:professores,id'],
            'checkin_id' => ['required', 'exists:check_ins,id'],
            
        ]);
    }

    //regras de validação
    public function regras() {
        $regras = [
            'crianca_id' => 'required|exists:criancas,id',
            'professor_id' => 'required|exists:professores,id',
            'checkin_id' => 'required|exists:check_ins,id',
            'motivo' => 'nullable|string|max:1000',
            'decisao_responsavel' => 'nullable|string|max:255',
            'propagada' => 'nullable|boolean',
            'dt_propagacao' => 'nullable|date',
            'atendida' => 'nullable|boolean',
            'dt_atendimento' => 'nullable|date',
        ];
    }
}
