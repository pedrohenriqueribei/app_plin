<?php

namespace App\Http\Controllers;

use App\Models\Crianca;
use App\Models\Igreja;
use App\Models\Mae;
use App\Models\Pai;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    //
    public function home() : View {
        $quantidade_criancas = Crianca::count();
        $quantidade_igrejas  = Igreja::count();
        $quantidade_maes = Mae::count();
        $quantidade_pais = Pai::count();

        return view('home', [
            'criancas_count' => $quantidade_criancas, 
            'igrejas_count'  => $quantidade_igrejas,
            'maes_count'     => $quantidade_maes,
            'pais_count'     => $quantidade_pais
        ]);
    }
}
