<?php

namespace App\Http\Controllers;

use App\Models\Crianca;
use Illuminate\Http\Request;

class CriancaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar do banco
        $criancas = Crianca::all();

        return view('crianca.index', ['criancas' => $criancas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('crianca.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validação
        $request->validate($this->regras(), $this->feedbacks());

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos_criancas', 'public');
            $dados['foto'] = $path;
        }

        Crianca::create($request->all());

        return redirect()->route('crianca.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Crianca $crianca)
    {
        //
        return view('crianca.show', ['crianca' => $crianca]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Crianca $crianca)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Crianca $crianca)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Crianca $crianca)
    {
        //
    }

    //validação
    public function regras() {
        return [
            'nome' => 'required|min:10|max:250',
            'data_nasc' => 'required|date|before:today',
            'sexo' => 'required',
            'pne' => 'required'
        ];
    }

    //mensagem de validação
    public function feedbacks() {
        return [
            'required' => 'Este campo é obrigatório',
            'min' => 'Informe o nome completo',
            'max' => 'Até 250 caracteres são permitidos'
        ];
    }
}
