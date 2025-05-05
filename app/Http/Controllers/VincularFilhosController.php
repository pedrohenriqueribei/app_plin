<?php

namespace App\Http\Controllers;

use App\Models\Crianca;
use App\Models\Mae;
use App\Models\Pai;
use Illuminate\Http\Request;

class vincularFilhosController extends Controller
{
    //objetivo mostrar todas as crianças e seus pais
    public function index(){
        $criancas = Crianca::whereNull('mae_id')
                            ->orWhereNull('pai_id')
                            ->get();
                            
        return view('admin.vincular-filhos.index', ['criancas' => $criancas]);
    }

    //objetivo enviar para o formulário com as mães
    public function showVincularForm(Crianca $crianca) {
        //envia todas as mães
        $maes = Mae::orderBy('nome')->get();

        //envia todas as pais
        $pais = Pai::orderBy('nome')->get();

        return view('admin.vincular-filhos.vincularPais', ['crianca' => $crianca, 'maes' => $maes, 'pais' => $pais]);
    }

    //salvar o vinculo
    public function update(Request $request, Crianca $crianca) {
        
        //validação
        $request->validate([
            'mae_id' => 'nullable|exists:maes,id',
            'pai_id' => 'nullable|exists:pais,id'
        ]);

        //vinculação
        $crianca->mae_id = $request->mae_id;
        $crianca->pai_id = $request->pai_id;

        $crianca->save();

        return redirect()->route('admin.vincular-filhos.index')->with('success', 'Pais vinculados com sucesso!');
    }
}
