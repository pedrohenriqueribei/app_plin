<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventoRequest;
use App\Models\CheckIn;
use App\Models\Coordenador;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Inscricao;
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
    public function index(Coordenador $coordenador, Igreja $igreja) : View
    {
        //eventos
        $hoje = now()->toDateString(); // Retorna no formato 'YYYY-MM-DD'

        $eventos = Evento::where('igreja_id', $igreja->id)
            ->whereDate('dt_inicio_inscricoes', '<=', $hoje)
            ->whereDate('dt_limite_inscricoes', '>=', $hoje)
            ->orderBy('dt_inicio', 'asc')
            ->get();

        return view('perfil.coordenador.igreja.evento.index', compact('coordenador', 'igreja', 'eventos'));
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
        $dados = $request->validated();
        $dados['taxa_inscricao'] = $dados['taxa_inscricao'] ?? null;

        $evento = new Evento($dados);
        $evento->igreja_id = $igreja->id;

        if ($request->hasFile('banner')) {
            $evento->banner = ImagemService::saveAsWebp($request->file('banner'), 'banners_eventos');
        }

        $evento->save();

        return view('perfil.coordenador.igreja.evento.show', compact('coordenador', 'igreja', 'evento'))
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
    public function update(EventoRequest $request, Coordenador $coordenador, Igreja $igreja, Evento $evento)
    {
        // Atualiza os campos com os dados já validados (sem _token, sem arquivo cru)
        $evento->fill($request->validated());

        // Garante que o evento continua associado à igreja correta
        $evento->igreja_id = $igreja->id;

        // Se houver novo banner, exclui o antigo e salva o novo
        if ($request->hasFile('banner')) {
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

    /**
     * Display a listing of the registered children for the event.
     */
    public function inscritos(Coordenador $coordenador, Igreja $igreja, Evento $evento): View
    {
        // Carrega o evento com as inscrições, crianças, responsáveis, classes e check-ins associados
        $evento->load([
            'inscricoes.crianca',
            'inscricoes.mae',
            'inscricoes.pai',
            'inscricoes.classe',
            'checkIns'
        ]);

        return view('perfil.coordenador.igreja.evento.inscritos', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'evento' => $evento
        ]);
    }

    /**
     * Store a newly created check-in in storage.
     */
    public function storeCheckIn(Request $request, Coordenador $coordenador, Igreja $igreja, Evento $evento, Inscricao $inscricao)
    {
        try {
            // Verifica se a criança já possui check-in neste evento para evitar duplicidade
            $checkinExistente = CheckIn::where('evento_id', $evento->id)
                ->where('crianca_id', $inscricao->crianca_id)
                ->first();

            if ($checkinExistente) {
                return redirect()->back()->with('erro', 'Esta criança já realizou check-in neste evento.');
            }

            // Cria o registro do check-in
            \App\Models\CheckIn::create([
                'evento_id' => $evento->id,
                'crianca_id' => $inscricao->crianca_id,
                'classe_id' => $inscricao->classe_id,
                // Adicione outros campos necessários da sua model CheckIn, se houver
            ]);

            return redirect()->back()->with('success', 'Check-in realizado com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('erro', 'Erro ao realizar check-in: ' . $e->getMessage());
        }
    }
}
