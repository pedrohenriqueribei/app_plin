<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCivil;
use App\Http\Requests\CoordenadorStoreRequest;
use App\Http\Requests\CoordenadorUpdateRequest;
use App\Models\Coordenador;
use App\Models\Igreja;
use App\Services\ImagemService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class CoordenadorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //selecionar todos coordenadores do banco
        $coordenadores = Coordenador::join('igrejas', 'coordenadores.igreja_id', '=', 'igrejas.id')
            ->orderBy('igrejas.nome')
            ->orderBy('coordenadores.nome')
            ->select('coordenadores.*') // Seleciona todas as colunas da tabela de pastores
            ->get();

        //direcionar para view index
        return view('admin.coordenador.index', ['coordenadores' => $coordenadores]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //lista de igrejas
        $igrejas = Igreja::orderBy('nome')->get();

        //redireciona
        return view('admin.coordenador.create', ['igrejas' => $igrejas]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CoordenadorStoreRequest $request)
    {
        //validação
        //pega todos os dados do request
        $dados = $request->validated();

        // Verifica e armazena a foto
        if ($request->hasFile('foto')) {
            //adiciona foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_coordenadores'
            );
        }

        Coordenador::create($dados);

        return redirect()->route('admin.coordenador.index')->with('success', "Coordenador de ensino ".$dados['nome']." cadastrado(a) com sucesso!!");
    }

    /**
     * Display the specified resource.
     */
    public function show (Coordenador $coordenador)
    {
        //redirecionar
        return view('admin.coordenador.show', ['coordenador' => $coordenador]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coordenador $coordenador)
    {
        //lista de igrejas
        $igrejas = Igreja::orderBy('nome')->get();

        //redirecionar para a view
        return view('admin.coordenador.edit', ['coordenador' => $coordenador, 'igrejas' => $igrejas]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CoordenadorUpdateRequest $request, Coordenador $coordenador)
    {
        //validação
        // Pega todos os dados do formulário
        $dados = $request->validated();

        // Verifica e armazena a nova foto (se enviada)
        if ($request->hasFile('foto')) {
            // Deleta a foto antiga, se existir
            ImagemService::delete($coordenador->foto);

            // Armazena a nova foto
            $dados['foto'] = ImagemService::saveAsWebp(
                $request->file('foto'),
                'fotos_coordenadores'
            );
        }

        // Atualiza senha somente se preenchida
        if (empty($dados['password'])) {
            unset($dados['password']);
        }

        //atualiza
        $coordenador->update($dados);

        //redireciona
        $genero = $coordenador->sexo == 'F' ? 'a' : 'o';

        return redirect()
            ->route('admin.coordenador.index')
            ->with('success', "Coordenador(a) de ensino {$coordenador->nome} atualizad{$genero} com sucesso!!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coordenador $coordenador)
    {
        //verifica se existe uma foto associada e remove do storage
        if($coordenador->foto && Storage::disk('public')->exists($coordenador)) {
            Storage::disk('public')->delete($coordenador->foto);
        }

        //soft
        $coordenador->delete();

        //redireciona
        return redirect()->route('admin.coordenador.index')->with('sucess', 'Coordenador removido com sucesso');
    }

    
}
