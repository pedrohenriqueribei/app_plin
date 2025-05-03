<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaiLoginController extends Controller
{
    //exibi o form de login de pai
    public function showLoginForm() {
        return view('auth.pai-login');
    }
}
