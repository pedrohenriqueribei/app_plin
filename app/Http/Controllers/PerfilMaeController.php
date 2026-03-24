<?php

namespace App\Http\Controllers;

use App\Http\Requests\CriancaStoreRequest;
use App\Http\Requests\CriancaUpdateRequest;
use App\Http\Requests\CriancaVincularPaisRequest;
use App\Http\Requests\MaeUpdateRequest;
use App\Models\Crianca;
use App\Models\Mae;
use App\Services\CriancaService;
use App\Services\MaeService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerfilMaeController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $mae = $request->route('mae');
            $crianca = $request->route('crianca');

            // Valida a mãe
            if ($mae && Auth::guard('mae')->id() !== $mae->id) {
                abort(403, 'Acesso não autorizado.');
            }

            // Valida a criança (se existir na rota)
            if ($crianca && $crianca->mae_id !== Auth::guard('mae')->id()) {
                abort(403, 'Criança não pertence a esta mãe.');
            }

            return $next($request);
        }); 
    }
        
    //index após logar
    public function show (Mae $mae){
        $mae->load(['checkIns' => function($query){
            $query->latest()->limit(10);
            },
            'filhos']);
            
        return view('perfil.mae.show', ['mae' => $mae ]);
    }

    //atualizar cadastro de mãe
    public function edit(Mae $mae) {
        return view('perfil.mae.edit', ['mae' => $mae]);
    }

    //atualizar
    public function update(MaeUpdateRequest $request, MaeService $maeService, Mae $mae)
    {
        //atualizar
        $maeService->update($mae, $request);

        return redirect()->route('perfil.mae.show', ['mae' => $mae])->with('success', 'Dados atualizados com sucesso!');
    }

    //deletar conta
    public function destroy(Mae $mae, MaeService $maeService){
        $maeService->destroy($mae);

        return redirect()
            ->route('home')
            ->with('success', 'Mãe removida com sucesso!');
    }

    //form atualizar senha
    public function formPassword(Mae $mae) {
        return view ('perfil.mae.password', ['mae' => $mae]);
    }

    //atualizar nova senha
    public function updatePassword(Request $request, Mae $mae)
    {
        // Validação
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed'
        ]);

        // Atualiza corretamente (model faz o hash)
        $mae->update([
            'password' => $validated['password']
        ]);

        Auth::guard('mae')->logout();

        return redirect()
            ->route('perfil.mae.login')
            ->with('success', 'Senha alterada com sucesso!');
    }

    
}
