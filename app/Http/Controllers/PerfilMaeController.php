<?php

namespace App\Http\Controllers;

use App\Models\Crianca;
use App\Models\Mae;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerfilMaeController extends Controller
{
    //index após logar
    public function show (Mae $mae){
        return view('perfil.mae.show', ['mae' => $mae, 'filhos' => $mae->filhos ]);
    }

    //atualizar cadastro de mãe
    public function edit(Mae $mae) {
        return view('perfil.mae.edit', ['mae' => $mae]);
    }

    //atualizar
    public function update(Request $request, Mae $mae){

        $maeCtrl = new MaeController();

        $maeCtrl->update($request, $mae, true);

        return redirect()->route('perfil.mae.show', ['mae' => $mae])->with('success', 'Dados atualizados com sucesso!');
    }

    //deletar conta
    public function destroy(Mae $mae){
        // Verifica se há uma foto associada e remove do storage
        if ($mae->foto && Storage::disk('public')->exists($mae->foto)) {
            Storage::disk('public')->delete($mae->foto);
        }

        // Exclui a mãe do banco de dados
        $mae->delete();

        // Redireciona com uma mensagem de sucesso
        return redirect()->route('home')->with('success', 'Mãe removida com sucesso!');
    }
}
