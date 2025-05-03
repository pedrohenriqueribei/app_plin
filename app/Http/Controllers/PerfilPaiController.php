<?php

namespace App\Http\Controllers;

use App\Models\Pai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerfilPaiController extends Controller
{
    //após logar
    public function show(Pai $pai){
        return view('perfil.pai.show', ['pai' => $pai, 'filhos' => $pai->filhos()]);
    }

    //formulário para atualizar pai
    public function edit(Pai $pai) {
        return view('perfil.pai.edit', ['pai' => $pai]);
    }

    //atualizar
    public function update(Request $request, Pai $pai) {

        $paiCtrl = new PaiController();

        $paiCtrl->update($request, $pai, true);

        return redirect()->route('perfil.pai.show',['pai' => $pai])->with('success', 'Dados atualizados com sucesso!!');
    }

    //deltar conta
    public function destroy(Pai $pai) {
        //verifica se há foto associada e remove do storage
        if ($pai->foto && Storage::disk('public')->exists($pai->foto)) {
            Storage::disk('public')->delete($pai->foto);
        }

        //excluir
        $pai->delete();

        //redireciona
        return redirect()->route('home')->with('success', 'Conta de Pai removido com sucesso!!');
    }
}
