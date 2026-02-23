<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Models\ParcelaContrato;
use Illuminate\Http\Request;

class ParcelaContratosController extends Controller
{
    //confirmar pagamento
    public function pagar(ParcelaContrato $parcelaContrato) {

        $parcelaContrato->status = 'pago';
        $parcelaContrato->dt_pagemento = now();

        //$parcelaContrato->update();

        $contrato = Contrato::find($parcelaContrato->contrato->id);
        dd($contrato);
        
        if($parcelaContrato->existeParcelaPendente($contrato->id)) {
            echo "tem parcela pendente";
        }

        return redirect()->back()->with('success', 'Parcela paga com sucesso!!');
    }
}
