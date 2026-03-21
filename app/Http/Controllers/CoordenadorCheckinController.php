<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\ClasseAluno;
use App\Models\Coordenador;
use App\Models\Crianca;
use App\Models\Culto;
use App\Models\Igreja;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CoordenadorCheckinController extends Controller
{
    /**
     *  exibir check-ins de hoje
     * 
     */
    public function checkinsHoje(Coordenador $coordenador, Igreja $igreja){
        $hoje = Carbon::today();

        //buscar os check-ins de hoje
        $checkins_culto = CheckIn::whereDate('created_at', $hoje)
            ->whereNotNull('culto_id')
            ->with(['culto', 'crianca', 'mae', 'pai']) // se quiser as relações na view
            ->get()
        ;
            
        $checkins_evento = CheckIn::whereDate('created_at', $hoje)
            ->whereNotNull('evento_id')
            ->with(['evento' , 'crianca' , 'mae' , 'pai'])
            ->get();

        
        $criancasDisponiveis = Crianca::whereDoesntHave('checkins', function ($query) use ($hoje) {
                $query->whereDate('created_at', $hoje);
            })
            ->orderBy('nome')
            ->get();
        
        

        return view ('perfil.coordenador.igreja.checkin_hoje', [
            'coordenador' => $coordenador, 
            'igreja' => $igreja, 
            'checkins_culto' => $checkins_culto,
            'checkins_evento' => $checkins_evento,
            'criancasDisponiveis' => $criancasDisponiveis,
        ]);
    }
    
    /**
     * coordenador fazer check-in manual de criança
     * 
     */
    public function checkinManual(Request $request, Coordenador $coordenador, Igreja $igreja, Culto $culto){

    
        $request->validate([
            'crianca_id' => 'required|exists:criancas,id',
        ]);

        try {
            $crianca = Crianca::findOrFail($request->crianca_id);

            $existe = CheckIn::where('crianca_id', $crianca->id)
                ->where('culto_id', $culto->id)
                ->whereDate('created_at', today())
                ->exists();

            if ($existe) {
                return back()->with('error', 'Essa criança já fez check-in neste culto.');
            }

            //descobrir a classe turma da criança de acordo com a idade da criança
            $classe = ClasseAluno::where('igreja_id', $igreja->id)
                ->where('idade_min', '<=', $crianca->idade)
                ->where('idade_max', '>=', $crianca->idade)
                ->first();

            CheckIn::create([
                'crianca_id'   => $crianca->id,
                'classe_id'    => $classe->id,
                'culto_id'     => $culto->id,
                'igreja_id'    => $igreja->id,
                'mae_id'       => $crianca->mae_id,
                'pai_id'       => $crianca->pai_id,
                'presenca'     => true,
                'dt_presenca'  => now(),
                
                'observacao_professor' => 'Check-in manual realizado pelo(a) coordenador(a) '.$coordenador->nome,
            ]);

            return back()->with('success', 'Criança adicionada na classe '.$classe->nome.' e presença confirmada!');

        } catch (\Exception $e) {
            // Se o erro persistir, descomente a linha abaixo para ver o culpado no arquivo storage/logs/laravel.log
             \Illuminate\Support\Facades\Log::error("Erro Checkin Manual: " . $e->getMessage());
            dd([
                'erro' => $e->getMessage(),
                'linha' => $e->getLine(),
                'arquivo' => $e->getFile()
            ]);
            return back()->with('error', 'Erro ao realizar check-in: Verifique se todos os campos da criança e da escala estão preenchidos.');
        }
    }

    //exibir criança
    public function show (Coordenador $coordenador, CheckIn $check_in){

        return view('perfil.coordenador.checkin.show', ['coordenador' => $coordenador, 'check_in' => $check_in]);
    }

    //atualizar turma da crianca pela idade
    public function atualizarTurma(Coordenador $coordenador, CheckIn $checkin) {
        // Encontrar a classe adequada pela idade
        $classe = ClasseAluno::where('idade_min', '<=', $checkin->crianca->idade)
            ->where('idade_max', '>=', $checkin->crianca->idade)
            ->first();

        if (!$classe) {
            return redirect()->back()->with('error', 'Nenhuma classe encontrada para a idade da criança.');
        }

        // Atualizar a classe do check-in
        $checkin->classe_id = $classe->id;
        $checkin->save();

        return redirect()->back()->with('success', "Turma atualizada para a criança: ".$checkin->crianca->nome." - Turma: $classe->nome");
    }
}
