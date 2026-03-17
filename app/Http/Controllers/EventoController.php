<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventoRequest;
use App\Models\Coordenador;
use App\Models\Evento;
use App\Models\Igreja;
use App\Services\ImagemService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EventoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Coordenador $coordenador, Igreja $igreja) : View
    {
        //mandar para view
        return view('perfil.coordenador.igreja.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EventoRequest $request, Coordenador $coordenador, Igreja $igreja)
    {
        $evento = new Evento($request->all());
        //converter o valor de (,) para (.) 
        $evento->taxa_inscricao = str_replace(',', '.', $request->taxa_inscricao);

        $evento['igreja_id'] = $igreja->id;

        //verifica e armazena o banner
        if($request->hasFile('banner')){
            $evento->banner = ImagemService::saveAsWebp(
                $request->file('banner'),
                'banners_eventos'
            );
        }

        $evento->save();

        return view('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento])
            ->with('success', 'Evento cadastrado com sucesso!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Coordenador $coordenador, Igreja $igreja, Evento $evento)
    {
        //
        return view('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coordenador $coordenador, Igreja $igreja, Evento $evento)
    {
        //retorna para a view de edição
        return view('perfil.coordenador.igreja.evento.edit', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coordenador $coordenador, Igreja $igreja, Evento $evento)
    {        
        // Atualiza os campos básicos com os dados do request
        $evento->fill($request->all());

        //converter o valor de (,) para (.) 
        $evento->taxa_inscricao = str_replace(',', '.', $request->taxa_inscricao);

        // Garante que o evento continua associado à igreja correta
        $evento->igreja_id = $igreja->id;

        // Se houver novo banner, exclui o antigo e salva o novo

        if($request->hasFile('banner')){
            ImagemService::delete($evento->banner);

            $evento->banner = ImagemService::saveAsWebp(
                $request->file('banner'),
                'banners_eventos'
            );
            
        }

        $evento->save();

        return view('perfil.coordenador.igreja.evento.show', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'evento' => $evento
        ])->with('success', 'Evento atualizado com sucesso!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coordenador $coordenador, Igreja $igreja, Evento $evento)
    {
        //excluir evento (cancelar)
        try {
            $evento->delete();
            return redirect()->route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja ])->with('success', 'Evento excluído com sucesso!!');
        } catch(Exception $e) {
            return redirect()->back()->with('erro', 'Erro ao excluir culto: ' . $e->getMessage());
        }
    }
}
