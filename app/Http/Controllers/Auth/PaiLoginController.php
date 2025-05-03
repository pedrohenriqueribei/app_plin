<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PaiController;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaiLoginController extends Controller
{
    //pai fazer cadastro
    public function registroDePai() : View {
        return view('perfil.pai.registrar');
    }

    //exibi o form de login de pai
    public function showLoginForm() {
        return view('auth.pai-login');
    }

    //registrar de fato
    public function store (Request $request) {
        $paiCtrl = new PaiController();

        $paiCtrl->store($request);

        return redirect()->route('perfil.pai.login');
    }
}
