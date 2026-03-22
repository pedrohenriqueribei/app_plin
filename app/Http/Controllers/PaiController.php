<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCivil;
use App\Http\Requests\PaiStoreRequest;
use App\Http\Requests\PaiUpdateRequest;
use App\Models\Pai;
use App\Services\ImagemService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar pais do banco
        $pais = Pai::all();

        return view('admin.pai.index', ['pais' => $pais]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PaiStoreRequest $request)
    {
        // Pega todos os dados do formulário
        $pai = new Pai($request->validated());

        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            $pai['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_pais'
            );
        }

        $pai->save();

        //Se houver dados de endereço no request para cadastrar
        if ($request->filled('endereco')) { 
            $pai->endereco()->create($request->input('endereco'));
        }

        return redirect()->route('admin.pai.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pai $pai)
    {
        //buscar os filhos 
        $filhos = $pai->filhos;

        //direcionar para a view de visualização
        return view('admin.pai.show', ['pai' => $pai, 'filhos' => $filhos]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pai $pai)
    {
        //direcionar para view de edição
        return view('admin.pai.edit', ['pai' => $pai]);
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(PaiUpdateRequest $request, Pai $pai)
    {

        $dados = $request->validated();

        // FOTO
        if ($request->hasFile('foto')) {

            $novaFoto = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_pais'
            );

            if ($pai->foto) {
                ImagemService::delete($pai->foto);
            }

            $dados['foto'] = $novaFoto;
        }

        // UPDATE
        $pai->update($dados);

        // ENDEREÇO
        if ($request->filled('endereco')) {
            $endereco = $request->input('endereco');

            if ($pai->endereco) {
                $pai->endereco()->update($endereco);
            } else {
                $pai->endereco()->create($endereco);
            }
        }

        return redirect()
            ->route('admin.pai.show', ['pai' => $pai])
            ->with('success', 'Cadastro atualizado com sucesso!!');
    }
        

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pai $pai)
    {
        // Verifica se há uma foto associada e remove do storage
        if ($pai->foto && Storage::disk('public')->exists($pai->foto)) {
            Storage::disk('public')->delete($pai->foto);
        }

        // Exclui a criança do banco de dados
        $pai->delete();

        // Redireciona com uma mensagem de sucesso
        return redirect()->route('admin.pai.index')->with('success', 'Cadastro de pai desativado com sucesso!');
    }
    
}
