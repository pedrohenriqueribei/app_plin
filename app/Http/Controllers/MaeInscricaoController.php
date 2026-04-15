<?php

namespace App\Http\Controllers;

use App\Enums\StatusPagamento;
use App\Enums\StatusParcelaInscricao;
use App\Http\Requests\StoreInscricaoRequest;
use App\Models\ClasseAluno;
use App\Models\Crianca;
use App\Models\Evento;
use App\Models\Igreja;
use App\Models\Inscricao;
use App\Models\Mae;
use App\Models\ParcelaInscricao;
use App\Services\ImagemService;
use App\Services\InscricaoService;
use App\Services\ParcelamentoService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class MaeInscricaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Mae $mae, Igreja $igreja)
    {
        $hoje = Carbon::today();

        $eventos = Evento::where('igreja_id', $igreja->id)
            ->whereDate('dt_inicio_inscricoes', '<=' , $hoje)
            ->whereDate('dt_limite_inscricoes', '>=' , $hoje)
            ->orderBy('dt_limite_inscricoes', 'asc')
            ->get();
            
        //view
        return view('perfil.mae.crianca.inscricao.index', [ 'mae' => $mae, 'eventos' => $eventos, 'igreja' => $igreja]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Mae $mae, Igreja $igreja, Evento $evento) : View
    {
        //view
        return view('perfil.mae.crianca.inscricao.create', ['mae' => $mae, 'igreja' => $igreja, 'evento' => $evento]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInscricaoRequest $request, InscricaoService $service, ParcelamentoService $parcelamentoService, Mae $mae, Igreja $igreja, Evento $evento)
    {
        
        $inscricao = $service->salvar(
            data: $request->validated(),
            maeId: $mae->id,
            paiId: null,
            evento: $evento,
            igreja: $igreja,
        );

        $parcelamentoService->gerar(
            inscricaoId: $inscricao->id,
            valorTotal: $evento->taxa_inscricao,
            quantidadeParcelas: $request->parcelamento,
            primeiroVencimento: now()
        );

        return redirect()->back()->with('success', 'Incrição feita com sucesso!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mae $mae, Igreja $igreja, Evento $evento, Inscricao $inscricao)  : View
    {
        //

        return view('perfil.mae.crianca.inscricao.show', ['mae' => $mae, 'igreja' => $igreja, 'evento' => $evento, 'inscricao' => $inscricao]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    //mãe anexar comprovante de pagamento de parcela form
    public function formAnexarComprovantePagamento(Mae $mae, Igreja $igreja, Evento $evento, Inscricao $inscricao, ParcelaInscricao $parcelaInscricao) : view {
        return view ('perfil.mae.crianca.inscricao.anexar', ['mae' => $mae, 'igreja' => $igreja, 'evento' => $evento, 'inscricao' => $inscricao, 'parcela_inscricao' => $parcelaInscricao]);
    }


    //atualizar com o comprovante em anexo
    public function anexarComprovanteStore(
        Request $request,
        $mae,
        $igreja,
        $evento,
        $inscricao,
        ParcelaInscricao $parcela_inscricao
    ){
        // ✅ Validação
        $request->validate([
            'forma_pagamento' => 'required|in:PIX,Cartão,Boleto,Dinheiro',
            'comprovante'     => 'required|file|mimes:jpg,jpeg,png,pdf,webp|max:2048',
        ]);

        $caminhoComprovante = null;

        // ✅ Upload usando seu service
        if ($request->hasFile('comprovante')) {

            $arquivo = $request->file('comprovante');

            // 👉 Se for imagem → usa o service (WEBP)
            if (in_array($arquivo->extension(), ['jpg', 'jpeg', 'png'])) {
                
                // remove antigo se existir
                ImagemService::delete($parcela_inscricao->comprovante);

                $caminhoComprovante = ImagemService::saveAsWebp(
                    $arquivo,
                    'comprovantes'
                );

            } else {
                // 👉 Se for PDF → salva normal
                $caminhoComprovante = $arquivo->store('comprovantes', 'public');
            }
        }

        // ✅ Atualiza a parcela
        $parcela_inscricao->update([
            'forma_pagamento' => $request->forma_pagamento,
            'dt_pagamento'    => now(),
            'comprovante'     => $caminhoComprovante,
            'status'          => 'aguardando_confirmacao',
        ]);

        return redirect()
            ->route('perfil.mae.inscricao.show', [
                'mae'       => $mae,
                'igreja'    => $igreja,
                'evento'    => $evento,
                'inscricao' => $inscricao,
            ])
            ->with('success', 'Comprovante enviado com sucesso!');
    }

    //mãe cancelar inscrição de filho
    public function cancelar (Mae $mae, Igreja $igreja, Evento $evento, Inscricao $inscricao) {

        $inscricao->status_pagamento = StatusPagamento::CANCELADO;
        $inscricao->update();

        return redirect()->back()->with('success', 'Inscrição cancelada com sucesso!!');
    }
}
