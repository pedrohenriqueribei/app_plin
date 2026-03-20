<?php

namespace App\Http\Controllers;

use App\Models\ClasseAluno;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    //
    public function professoresPorClasse($classeId)
    {
        $classe = ClasseAluno::with(['professores' => function ($query) {
            $query->ativos()
                ->orderBy('nome');
        }])->find($classeId);

        if (!$classe) {
            return response()->json([]);
        }

        return response()->json($classe->professores);
    }
}
