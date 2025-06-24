<?php

namespace App\Http\Controllers;

use App\Models\ClasseAluno;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    //
    public function professoresPorClasse($classeId)
    {
        //para filtrar apenas professores ativos
        $classe = ClasseAluno::with(['professores' => function($query){
            $query->where(function ($q){
                $q->whereNull('dt_saida')
                  ->orWhere('dt_saida', '>', now());
            });
        }])->find($classeId);

        if (!$classe) {
            return response()->json([]);
        }

        return response()->json($classe->professores);
    }
}
