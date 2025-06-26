<?php

namespace App\Http\Controllers;

use App\Models\Crianca;
use App\Models\Mae;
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

            if ($mae && Auth::guard('mae')->id() !== $mae->id) {
                abort(403, 'Acesso não autorizado.');
            }

            return $next($request);
        })->only(['show', 'edit', 'update', 'destroy', 'formPassword', 'updatePassword', 'prole', 'proleCreate', 'proleShow', 'proleStore', 'proleEdit', 'proleUpdate']); 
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

    //form atualizar senha
    public function formPassword(Mae $mae) {
        return view ('perfil.mae.password', ['mae' => $mae]);
    }

    //atualizar nova senha
    public function updatePassword (Request $request, Mae $mae) {
        // Validação
        $validated = $request->validate([
            'password'     => 'required|string|min:8|confirmed'
        ]);

        //criptografar a senha
        $mae->password = Hash::make($validated['password']);

        $mae->update();

        Auth::guard('mae')->logout(); // Desloga

        return redirect()->route('perfil.mae.login')->with('success', 'Senha alterada sucesso!!');
    }

    //vincular filhos
    public function prole(Request $request) {
        $mae = Mae::where('id', $request->input('mae_id'))->first();
        //validar
        $request->validate($this->regras(), $this->mensagens());

        $crianca = Crianca::where('nome', $request->input('nome'))->first();

        if(is_null($crianca)){ //verifica
            return redirect()->route('perfil.mae.show', ['mae' => $mae])->with('adv', 'Não foi encontrada nenhuma criança cadastrada com este nome.');
        }
        elseif(isset($crianca->mae)){
            return redirect()->route('perfil.mae.show', ['mae' => $mae])->with('error', 'A criança informada já possui mãe cadastrada.');
        }
        else {
            $crianca->mae_id = $mae->id;
            $crianca->save();
            return redirect()->route('perfil.mae.show', ['mae' => $mae])->with('info', $crianca->sexo == 'M' ? "O seu filho $crianca->nome foi vinculado com sucesso!!" : "A sua filha $crianca->nome foi vinculada com sucesso!!!");
        }
    }

    //envia para o formulário para a mãe cadastrar seu filho(a)
    public function proleCreate() : View {
        return view('perfil.mae.prole_create');
    }

    //salva o cadastro do filho a a partir da rota de mãe
    public function proleStore(Request $request) {
        //busca a mãe logada
        $mae = Mae::find(auth()->guard('mae')->user()->id);
        
        //usar a controle já existente para salvar a criança
        $filhoCtrl = new CriancaController();
        
        //salva a criança
        $filhoCtrl->store($request);
       
        //busca a criança
        $crianca = Crianca::where('nome', $request->input('nome'))->first();

        //faz a vinculação e salva
        $crianca->mae_id = $mae->id;
        $crianca->save();

        return redirect()->route('perfil.mae.show', ['mae' => $mae->id])->with('success', $crianca->sexo == 'M' ? "Querida mãe $mae->nome, o seu filho $crianca->nome foi cadastrado com sucesso!" : "Querida mãe $mae->nome, a sua filha $crianca->nome foi cadastrada com sucesso!");

        /**
         * 1. vincular criança a mãe OK
         * 2. redirecionar corretamente para o perfil da mãe OK
         * 3. botão com nome da pessoa logada
         * 4. editar filhos
         * 5. criança tem que ter nome unico
         */
    }

    //exibi a criança(filho)
    public function proleShow(Crianca $crianca) {
        //carregar o culto e evento vinculado ao check-in
        $crianca->load(['checkIns.culto', 'checkIns.evento', 'checkIns.mae', 'checkIns.pai']);
        return view('perfil.mae.prole_show', ['crianca' => $crianca]);
    }

    //direcionar para a view de edição de criança
    public function proleEdit(Crianca $crianca) : View {
        return view('perfil.mae.prole_edit', ['crianca' => $crianca]);
    }

    //atualizar cadastro de filho a partir das rotas de mãe
    public function proleUpdate(Request $request, Crianca $crianca) {
        //busca a mãe logada
        $mae = Mae::find(auth()->guard('mae')->user()->id);
        
        //usar a controle já existente para salvar a criança
        $filhoCtrl = new CriancaController();
        
        //salva a criança
        $filhoCtrl->update($request, $crianca);

        //faz a vinculação e salva
        $crianca->mae_id = $mae->id;
        $crianca->save();

        return redirect()->route('perfil.mae.show', ['mae' => $mae->id])->with('success', 
            $crianca->sexo == 'M' ? "Querida mãe $mae->nome, o seu filho $crianca->nome foi atualizado com sucesso!" : 
            "Querida mãe $mae->nome, a sua filha $crianca->nome foi atualizada com sucesso!");

    }

    //validação para a vinculação da prole
    public function regras (){
        return [
            'nome' => 'required|string|min:10|max:250',
        ];
    }

    //mensagens de validação
    public function mensagens() {
        return [
            'required' => 'Informar o nome da criança é necessário para vincular',
            'string'   => 'Informe um nome válido',
            'min'      => 'O nome precisa ter mais que 15 caracteres',
            'max'      => 'O nome precisa ter menos que 250 caracteres',
        ];
    }
}
