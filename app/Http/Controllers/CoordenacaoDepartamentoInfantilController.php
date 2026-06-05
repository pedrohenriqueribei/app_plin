<?php

namespace App\Http\Controllers;

use App\Models\Coordenador;
use App\Models\Crianca;
use App\Models\Igreja;
use Illuminate\Http\Request;

class CoordenacaoDepartamentoInfantilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Coordenador $coordenador, Igreja $igreja)
    {
        //pesquisa
        $query = $coordenador->igreja->professores()->ativos()->orderBy('nome');

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where('nome', 'LIKE', "%{$searchTerm}%");
        }

        // Pagina o resultado (mantendo o filtro)
        $professores = $query->paginate(12);
        
        $coordenadores = Coordenador::ativos()
            ->where('igreja_id', $igreja->id)
            ->paginate(10);

        $igreja = Igreja::with(['coordenadores' => fn($q) => $q->ativos()])->findOrFail($igreja->id);

        return view('perfil.coordenador.gestao.coordenacao.index', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'classes' => $igreja->classeAlunos,
            'professores' => $professores,
            'hasSearch' => $request->filled('search'),
            'coordenadores' => $coordenadores
        ]);
    }

    /**
     * Exibir todas crianças
     */
    public function criancas(Coordenador $coordenador, Igreja $igreja) {
        $criancas = Crianca::whereHas('checkIns', function ($query) use ($igreja) {
                $query->where('igreja_id', $igreja->id);
            })
            ->orderBy('nome', 'asc')
            ->get();
        
        return view('perfil.coordenador.gestao.coordenacao.criancas.index', compact('coordenador', 'igreja', 'criancas'));
    }

    /**
     * Exibir todas crianças que não estão permitidas uso de imagem
     */
    public function criancasUsoImagemNegada(Coordenador $coordenador, Igreja $igreja) {
        $criancas = Crianca::whereHas('checkIns', function ($query) use ($igreja) {
            $query->where('igreja_id', $igreja->id);
        })
        ->where('autoriza_imagem', 0)
        ->orderBy('nome', 'asc')
        ->get();
        
        return view('perfil.coordenador.gestao.coordenacao.criancas.index', compact('coordenador', 'igreja', 'criancas'));
    }


    /**
     * Exibir informações de uma criança
     */
    public function criancaShow (Coordenador $coordenador, Igreja $igreja, Crianca $crianca) {
        return view ('perfil.coordenador.gestao.coordenacao.criancas.show', compact('coordenador', 'igreja', 'crianca'));
    }
}
