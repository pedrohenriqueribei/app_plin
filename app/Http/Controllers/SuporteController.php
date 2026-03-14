<?php

namespace App\Http\Controllers;

use App\Models\Contato;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuporteController extends Controller
{
    //
    public function faleConosco(){
        return view ('fale-conosco');
    }

    public function enviarContato(Request $request){

        $request->validate([
            'assunto' => 'required|string',
            'prioridade' => 'required|in:baixa,alta',
            'mensagem' => 'required|string|min:10',
        ]);

        Contato::create([
            'user_id' => Auth::id(), // Pega o ID de quem está logado
            'assunto' => $request->assunto,
            'prioridade' => $request->prioridade,
            'mensagem' => $request->mensagem,
        ]);

        return back()->with('sucesso', 'Recebemos sua mensagem! Nossa equipe entrará em contato em breve.');
    }

    public function index()
    {
        // Traz as mensagens mais recentes primeiro e com paginação
        $mensagens = Contato::with('user')->latest()->paginate(10);
        return view('admin.fale-conosco.index', compact('mensagens'));
    }

    public function marcarComoLido(Contato $contato)
    {
        $contato->update(['lido' => true]);
        return back()->with('sucesso', 'Mensagem marcada como lida!');
    }
}
