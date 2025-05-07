<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfessorRequest;
use App\Models\Coordenador;
use App\Models\Igreja;
use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilCoordenadorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //exibi todos os coordenadores
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //criar um coordenador
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //salvar um coordenador
    }

    /**
     * Display the specified resource.
     */
    public function show(Coordenador $coordenador) : View
    {
        // Carrega o coordenador e a igreja, incluindo os professores ordenados por nome.
        $coordenador->load(['igreja.professores' => function ($query) {
            $query->orderBy('nome');
        }]);
        
        //exibir coordenador
        return view('perfil.coordenador.show', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coordenador $coordenador) : View
    {
        /** estudar a possibilidade 
         * se o coordenador terá permissão de alterar a igreja
        */

        //igrejas
        $igrejas = Igreja::orderBy('nome')->get();

        return view('perfil.coordenador.edit', ['coordenador' => $coordenador, 'igrejas' => $igrejas]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coordenador $coordenador)
    {
        //atualizar Coordenador
        $coord_ctrl = new CoordenadorController();
        $coord_ctrl->update($request, $coordenador);

        return redirect()->route('perfil.coordenador.show', ['coordenador' => $coordenador]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coordenador $coordenador)
    {
        //excluir conta de coordenador
        $coordenador->delete();

        return redirect()->route('/');
    }

    //formulário para cadastrar professor
    public function prof_create(Coordenador $coordenador) : View {
        $igrejas = Igreja::all();
        return view('perfil.coordenador.prof_create', ['coordenador' => $coordenador, 'igrejas' => $igrejas]);
    }

    //salvar professor
    public function prof_store(ProfessorRequest $request) {

        $prof = new Professor($request->all());

        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos_professores', 'public');
            $prof['foto'] = $path; // adiciona ao array
        }

        $prof->save();

        return redirect()->route('perfil.coordenador.show', ['coordenador' => $request->input('coordenador')]);
    }

    //coordenador visualizar professor

    //coordenador editar professor

    //coordenador logado na barra superior

    //coordenador configurar as classes para cada professor

    //coordenador ver classes

    //coordenador editar classes

    //coordenador pode ver dados da igreja -pastores -coordenadores -professores -turmas
}
