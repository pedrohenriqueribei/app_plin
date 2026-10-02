<?php

namespace App\Http\Controllers;

use App\Enums\StatusDevocional;
use App\Models\Devocional;
use App\Models\Igreja;
use App\Models\Mae;
use Illuminate\Http\Request;

class DevocionalMaeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Mae $mae, Igreja $igreja)
    {
        $hoje = now()->toDateString();

        $devocionais = Devocional::where('igreja_id', $igreja->id)
            ->where('status_devocional', StatusDevocional::PUBLICADO)
            ->whereDate('data_inicio', '<=', $hoje)
            ->where(function ($query) use ($hoje) {
                $query->whereDate('data_fim', '>=', $hoje)
                    ->orWhereNull('data_fim');
            })
            ->withCount('tarefas') // Carrega a contagem de tarefas para os badges da view
            ->orderBy('data_inicio', 'asc')
            ->get();

        return view('perfil.mae.devocional.index', compact('devocionais', 'igreja'));
    }


    /**
     * Display the specified resource.
     */
    public function show(Igreja $igreja, Devocional $devocional)
    {
        //
        return view('perfil.mae.devocional.show', compact('devocional', 'igreja'));
    }

    
}
