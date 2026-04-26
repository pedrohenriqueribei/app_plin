<?php

namespace App\Http\Controllers;

use App\Models\Chamada;
use App\Models\CheckIn;
use App\Models\Escala;
use App\Models\Professor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Events\NovaChamadaCriada;
use App\Models\Crianca;
use App\Enums\StatusEscala;

class TurmaProfessorController extends Controller
{
    //exibir todas as turmas vinculadas ao professor
    public function index(Professor $professor, Escala $escala){

    }
    
    //exibir a turma do dia do professor escalado
    public function show (Professor $professor, Escala $escala){
        $dateEscala = Carbon::parse($escala->dt_escala)->toDateString();


        $checkinCriancas = CheckIn::where('classe_id', $escala->classe_id)
            ->whereDate('created_at', $dateEscala) // certifique-se que a coluna seja "data" ou "dt_checkin"
            ->where('culto_id', $escala->culto->id)
            ->with('crianca') // carrega os dados da criança
            ->get();

        $totalPresentes = $checkinCriancas->where('presenca', true)->count();
        $totalFaltas = $checkinCriancas->where('presenca', false)->count();
        
        $totalComRestricaoAlimentar = $checkinCriancas->whereNotNull('crianca.restricao_alimentar')->count();
        $totalComAlergia = $checkinCriancas->whereNotNull('crianca.alergias')->count();
        $totalPne = $checkinCriancas->where('pne', true)->count();

        $checkinsIds = $checkinCriancas->pluck('crianca_id');
        // 1. Pegamos a classe através da escala
        $classe = $escala->classe;

        // 2. Calculamos as datas limites com Carbon
        // Para ter X anos hoje, a pessoa precisa ter nascido entre (hoje - X+1 anos + 1 dia) e (hoje - X anos)
        $dataLimiteMinima = now()->subYears($classe->idade_max + 1)->addDay()->startOfDay();
        $dataLimiteMaxima = now()->subYears($classe->idade_min)->endOfDay();

        // 3. Filtramos as crianças pela data de nascimento
        $criancasDisponiveis = Crianca::whereNotIn('id', $checkinsIds)
            ->whereBetween('data_nasc', [$dataLimiteMinima, $dataLimiteMaxima])
            ->orderBy('nome')
            ->get();
            
        return view('perfil.professor.turma.show', [
            'professor' => $professor, 
            'escala' => $escala, 
            'checkinCriancas' => $checkinCriancas, 
            'totalPresentes' => $totalPresentes,
            'totalFaltas' => $totalFaltas,
            'totalComRestricaoAlimentar' => $totalComRestricaoAlimentar,
            'totalComAlergia' => $totalComAlergia,
            'totalPne' => $totalPne,
            'criancasDisponiveis' => $criancasDisponiveis
            ]);
    }

    //exibir informações da criança
    public function criancaShow(Professor $professor, Escala $escala, CheckIn $check_in) {
        //$check_in->load('acionamentos');
        return view('perfil.professor.turma.crianca.show', ['professor' => $professor, 'escala' => $escala, 'check_in' => $check_in, 'crianca' => $check_in->crianca]);
    }

    //atualizar observação do professor no check-in da criança
    public function atualizarObservacaoProfessor(Request $request, Professor $professor, Escala $escala, CheckIn $check_in){

        //verifica se está no horaário de culto
        if (!$escala->estaNoHorarioDoCulto()) {
            return redirect()->back()->with('error', 'A chamada só pode ser feita no horário do culto, na data correta.');
        }
        
        // Validação
        $validated = $request->validate([
            'observacao_professor' => 'nullable|string|max:255',
        ]);

        $check_in->observacao_professor = $validated['observacao_professor'];

        $check_in->update();

        echo $request->input('observacao_professor');
        return redirect()->back()->with('success', 'Observação atualizada com sucesso!!!');
    }

    //fazer chamada e confirmar presença da criança na turma
    public function confirmarPresenca(Professor $professor, Escala $escala, CheckIn $check_in) {

        if (!$escala->estaNoHorarioDoCulto()) {
            return redirect()->back()->with('error','A chamada só pode ser feita no horário do culto, na data correta.');
        }

        // Se passou nas verificações, registra presença
        $check_in->presenca = true;
        $check_in->dt_presenca = now();
        $check_in->professor()->associate($professor);

        $check_in->update();

        return redirect()->back()->with('status', 'Presença confirmada com sucesso.');
    }

    //fazer chamada e não confirmar presença da criança na turma
    public function marcarFalta(Professor $professor, Escala $escala, CheckIn $check_in) {

        if (!$escala->estaNoHorarioDoCulto()) {
            return redirect()->back()->with('error', 'A chamada só pode ser feita no horário do culto, na data correta.');
        }
        
        $check_in->presenca = false;
        $check_in->dt_presenca = now();
        $check_in->professor()->associate($professor);
        
        $check_in->update();

        return redirect()->back()->with('success', 'Falta marcada com sucesso.');
    }

    //chamar responsável
    public function chamarResponsavel(Professor $professor, Escala $escala, CheckIn $check_in) {
        
        if (!$escala->estaNoHorarioDoCulto()) {
            return redirect()->back()->with('error', 'A chamada só pode ser feita no horário do culto, na data correta.');
        }

        if(!$check_in->presenca) {
            return redirect()->back()->with('adv', 'Para solicitar a presença de responsável, é necessário marcar presença da criança');
        }

        return view ('perfil.professor.turma.chamar_responsavel.create', ['professor' => $professor, 'escala' => $escala, 'check_in' => $check_in]);
    }

    //salvar o registro de chamar responsável
    public function registrarChamadaDoResponsavel(Request $request, Professor $professor, Escala $escala, CheckIn $check_in) {

        if (!$escala->estaNoHorarioDoCulto()) {
            return redirect()->back()->with('error', 'A chamada só pode ser feita no horário do culto, na data correta.');
        }

        // Verifica se já existe uma chamada em aberto para este check-in
        if ($check_in->temChamadaEmAberto()) {
            return redirect()->back()->with('error', 'Já existe uma chamada em aberto para este responsável. Obs: só é possível abrir outra solicitação depois que a atual seja atendida.');
        }

        $chamada = new Chamada();
        $chamada->crianca()->associate($check_in->crianca);
        $chamada->professor()->associate($professor);
        $chamada->checkin()->associate($check_in);
        $chamada->igreja()->associate($check_in->igreja);
        $chamada->motivo = $request->input('motivo');

        $chamada->save();

        //realizar atualização em tempo real
        broadcast(new NovaChamadaCriada($chamada))->toOthers();

        return redirect()->route('perfil.professor.escala.turma.show', ['professor' => $professor, 'escala' => $escala])->with('success', 'Responsável será acionado!');
    }

    //confirmar chegada do responsável
    public function confirmarChegadaResponsavel(Professor $professor, Escala $escala, CheckIn $check_in, Chamada $chamada) {
        //verifica se está dentro do horário de culto
        if (!$escala->estaNoHorarioDoCulto()) {
            return redirect()->back()->with('error', 'A chamada só pode ser feita no horário do culto, na data correta do culto.');
        }

        $chamada->atendida = true;
        $chamada->dt_atendimento = now();

        $chamada-> update();

        return redirect()->back()->with('success', 'Presença dos pais e/ou responsáveis confirmado com sucesso');
    }


    /**
     * Professor fazer check-in manual de criança
     */
    public function checkinManual(Request $request, Professor $professor, Escala $escala)
    {
        $request->validate([
            'crianca_id' => 'required|exists:criancas,id',
        ]);

        try {
            $crianca = Crianca::findOrFail($request->crianca_id);

            $existe = CheckIn::where('crianca_id', $crianca->id)
                ->where('culto_id', $escala->culto_id)
                ->whereDate('created_at', today())
                ->exists();

            if ($existe) {
                return back()->with('error', 'Essa criança já fez check-in neste culto.');
            }

            // Usamos o create diretamente no relacionamento para garantir o escala_id
            CheckIn::create([
                'crianca_id'   => $crianca->id,
                'classe_id'    => $escala->classe_id,
                'culto_id'     => $escala->culto_id,
                'igreja_id'    => $escala->igreja_id,
                'mae_id'       => $crianca->mae_id,
                'pai_id'       => $crianca->pai_id,
                'presenca'     => true,
                'dt_presenca'  => now(),
                'professor_id' => $professor->id,
                'observacao_professor' => 'Check-in manual realizado pelo professor '.$professor->nome,
            ]);

            return back()->with('success', 'Criança adicionada e presença confirmada!');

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
}
