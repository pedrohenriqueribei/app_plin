<?php

namespace App\Http\Controllers;

use App\Models\ParcelaContrato;
use Illuminate\Http\Request;

class ParcelaContratosController extends Controller
{
    //confirmar pagamento
    public function pagar(ParcelaContrato $parcelaContrato) {

        $parcelaContrato->status = 'pago';
        $parcelaContrato->dt_pagemento = now();

        $parcelaContrato->update();

        return redirect()->back()->with('success', 'Parcela paga com sucesso!!');
    }
}
