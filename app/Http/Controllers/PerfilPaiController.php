<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaiUpdateRequest;
use App\Models\Crianca;
use App\Models\Pai;
use App\Services\PaiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class PerfilPaiController extends Controller
{

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $pai = $request->route('pai');

            if ($pai && Auth::guard('pai')->id() !== $pai->id) {
                abort(403, 'Acesso não autorizado.');
            }

            return $next($request);
        })->only(['show', 'edit', 'update', 'destroy', 'formPassword', 'updatePassword', 'prole', 'proleCreate', 'proleShow', 'proleStore', 'proleEdit', 'proleUpdate']); 
    }

    //após logar
    public function show(Pai $pai){
        $pai->load(['filhos', 'checkIns' => function($query){
            $query->latest()->limit(10);
        }]);

        return view('perfil.pai.show', ['pai' => $pai]);
    }

    //formulário para atualizar pai
    public function edit(Pai $pai) {
        return view('perfil.pai.edit', ['pai' => $pai]);
    }

    //atualizar
    public function update(PaiUpdateRequest $request, Pai $pai, PaiService $service) {

        $service->atualizar($pai, $request->validated());

        return redirect()->route('perfil.pai.show',['pai' => $pai])->with('success', 'Dados atualizados com sucesso!!');
    }

    //deletar conta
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

    //form atualizar senha
    public function formPassword(Pai $pai) {
        return view ('perfil.pai.password', ['pai' => $pai]);
    }

    //atualizar nova senha
    public function updatePassword (Request $request, Pai $pai) {
        // Validação
        $validated = $request->validate([
            'password'     => 'required|string|min:8|confirmed'
        ]);

        //criptografar a senha
        $pai->password = $validated['password'];

        $pai->update();

        Auth::guard('pai')->logout(); // Desloga

        return redirect()->route('perfil.pai.login')->with('success', 'Senha alterada sucesso!!');
    }


    //envia para o formulário para a pai cadastrar seu filho(a)
    public function proleCreate() : View {
        return view('perfil.pai.prole_create');
    }

    //salvar o cadastro de filho a partir da rota do pai
    public function proleStore(Request $request){
        //buscar pai logado
        $pai = Pai::find(auth()->guard('pai')->user()->id);

        //usar controller existente
        $filhoCtrl = new CriancaController();

        //salvar a criança
        $filhoCtrl->store($request);

        //busar a criança que foi salva agora
        $crianca = Crianca::where('nome', $request->input('nome'))->first();

        //fazer a vinculação com pai
        $crianca->pai_id = $pai->id;
        $crianca->save();

        return redirect()->route('perfil.pai.show', ['pai' => $pai])->with('success', $crianca->sexo == 'M' ? "Prezado pai $pai->nome, o seu filho $crianca->nome foi cadastrado com sucesso!" : "Prezado pai $pai->nome, a sua filha $crianca->nome foi cadastrada com sucesso!");
    }

    //vincular filhos
    public function prole(Request $request) {
        $pai = Pai::where('id', $request->input('pai_id'))->first();
        
        //validar
        $request->validate($this->regras(), $this->mensagens());

        $crianca = Crianca::where('nome', $request->input('nome'))->first();

        if(is_null($crianca)){ //verifica
            return redirect()->route('perfil.pai.show', ['pai' => $pai])->with('adv', 'Não foi encontrada nenhuma criança cadastrada com este nome.');
        }
        elseif(isset($crianca->pai)){
            return redirect()->route('perfil.pai.show', ['pai' => $pai])->with('error', 'A criança informada já possui mãe cadastrada.');
        }
        else {
            $crianca->pai_id = $pai->id;
            $crianca->save();
            return redirect()->route('perfil.pai.show', ['pai' => $pai])->with('info', $crianca->sexo == 'M' ? "O seu filho $crianca->nome foi vinculado com sucesso!!" : "A sua filha $crianca->nome foi vinculada com sucesso!!!");
        }
    }

    //exibir dados da criança
    public function proleShow(Crianca $crianca) : View {
        //carregar check-ins da criaça
        $crianca->load(['checkIns.culto', 'checkIns.evento', 'checkIns.pai', 'checkIns.pai']);
        return view('perfil.pai.prole_show', ['crianca' => $crianca]);
    }

    //edita dados do filho
    public function proleEdit(Crianca $crianca) {
        return view('perfil.pai.prole_edit', ['crianca' => $crianca]);
    }

    //atualizar cadastro de filho a partir das rotas de mãe
    public function proleUpdate(Request $request, Crianca $crianca) {
        //busca a mãe logada
        $pai = Pai::find(auth()->guard('pai')->user()->id);
        
        //usar a controle já existente para salvar a criança
        $filhoCtrl = new CriancaController();
        
        //salva a criança
        $filhoCtrl->update($request, $crianca);

        //faz a vinculação e salva
        $crianca->pai_id = $pai->id;
        $crianca->save();

        return redirect()->route('perfil.pai.show', ['pai' => $pai->id])->with('success', 
            $crianca->sexo == 'M' ? "Prezado pai $pai->nome, o seu filho $crianca->nome foi atualizado com sucesso!" : 
            "Prezado pai $pai->nome, a sua filha $crianca->nome foi atualizada com sucesso!");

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
