<?php

namespace App\Http\Controllers;

use App\Models\Crianca;
use App\Models\Mae;
use Illuminate\Http\Request;

class PerfilMaeController extends Controller
{
    //index após logar
    public function index (Mae $mae){
        return view('perfil.mae.index', ['mae' => $mae, 'filhos' => $mae->filhos ]);
    }
}
