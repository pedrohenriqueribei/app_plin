<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GestaoController extends Controller
{
    //Painel Inicial de Gestão administrativa
    public function painelInicial(){
        return view('admin.dashboard');
    }
}
