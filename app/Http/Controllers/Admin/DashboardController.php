<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

/**
 * Dashboard analítico do app_yeled
 * Estilo: TailAdmin (Tailwind) + dark mode toggle (Alpine.js).
 *
 * IMPORTANTE: este controller usa o Query Builder (DB::table) em vez de Models
 * para funcionar mesmo se algum Model ainda não estiver criado. Se você já
 * tem Models (Crianca, CheckIn, Evento, Escala, Inscricao, Contato), pode
 * trocar livremente — os nomes das tabelas batem com suas migrations.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $hoje      = Carbon::today();
        $inicioMes = Carbon::now()->startOfMonth();
        $fimMes    = Carbon::now()->endOfMonth();
        $mes6Atras = Carbon::now()->subMonths(5)->startOfMonth();

        // ============================================================
        // BLOCO 1 — CRIANÇAS, CLASSES E CHECK-INS
        // ============================================================
        $totalCriancas       = DB::table('criancas')->count();
        $totalClasses        = DB::table('classe_alunos')->count();
        $totalIgrejas        = DB::table('igrejas')->where('ativo', true)->count();
        $checkinsHoje        = DB::table('check_ins')->whereDate('created_at', $hoje)->count();
        $checkinsMes         = DB::table('check_ins')->whereBetween('created_at', [$inicioMes, $fimMes])->count();

        // Distribuição por sexo
        $criancasPorSexo = DB::table('criancas')
            ->select('sexo', DB::raw('COUNT(*) as total'))
            ->groupBy('sexo')->pluck('total', 'sexo');

        // Crianças por classe (top 8)
        $criancasPorClasse = DB::table('classe_alunos as c')
            ->leftJoin('criancas as cr', function ($j) {
                // Crianças associadas via inscrições/check-ins recentes
                $j->on('cr.id', '=', DB::raw('cr.id'));
            })
            ->select('c.nome', DB::raw('(SELECT COUNT(DISTINCT i.crianca_id) FROM inscricoes i WHERE i.classe_id = c.id) as total'))
            ->groupBy('c.id', 'c.nome')
            ->orderByDesc('total')
            ->limit(4)
            ->get();

        // Check-ins últimos 6 meses (linha temporal)
        $checkinsSerie = DB::table('check_ins')
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mes"),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', $mes6Atras)
            ->groupBy('mes')->orderBy('mes')->get();

        // ============================================================
        // BLOCO 2 — EVENTOS E INSCRIÇÕES
        // ============================================================
        $eventosAtivos    = DB::table('eventos')->whereDate('dt_fim', '>=', $hoje)->count();
        $totalInscricoes  = DB::table('inscricoes')->count();
        $inscricoesMes    = DB::table('inscricoes')->whereBetween('created_at', [$inicioMes, $fimMes])->count();

        // Receita estimada (status_pagamento >= 1 considerado pago/parcial — ajuste se necessário)
        $receitaEstimada = DB::table('inscricoes as i')
            ->join('eventos as e', 'e.id', '=', 'i.evento_id')
            ->where('i.status_pagamento', '>=', 1)
            ->sum(DB::raw('COALESCE(e.taxa_inscricao, 0)'));

        $proximosEventos = DB::table('eventos as e')
            ->leftJoin('igrejas as ig', 'ig.id', '=', 'e.igreja_id')
            ->select('e.id', 'e.nome', 'e.dt_inicio', 'e.tipo_evento', 'ig.nome as igreja',
                DB::raw('(SELECT COUNT(*) FROM inscricoes i WHERE i.evento_id = e.id) as inscritos'))
            ->whereDate('e.dt_inicio', '>=', $hoje)
            ->orderBy('e.dt_inicio')
            ->limit(5)->get();

        // ============================================================
        // BLOCO 3 — EQUIPE (PROFESSORES, ESCALAS, APOIO)
        // ============================================================
        $totalProfessores   = DB::table('professores')->count();
        $totalCoordenadores = DB::table('coordenadores')->count();
        $escalasMes         = DB::table('escalas')->whereBetween('dt_escala', [$inicioMes, $fimMes])->count();

        $escalasPorStatus = DB::table('escalas')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->whereBetween('dt_escala', [$inicioMes, $fimMes])
            ->groupBy('status')->pluck('total', 'status');

        $proximasEscalas = DB::table('escalas as es')
            ->join('professores as p', 'p.id', '=', 'es.professor_id')
            ->join('classe_alunos as c', 'c.id', '=', 'es.classe_id')
            ->select('es.id', 'es.dt_escala', 'p.nome as professor', 'c.nome as classe', 'es.status')
            ->whereDate('es.dt_escala', '>=', $hoje)
            ->orderBy('es.dt_escala')
            ->limit(6)->get();

        // ============================================================
        // BLOCO 4 — PAIS/MÃES E CONTATOS
        // ============================================================
        $totalMaes        = DB::table('maes')->count();
        $totalPais        = DB::table('pais')->count();
        $cadastrosRecentes = DB::table('criancas')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->count();
        $contatosNaoLidos = DB::table('contatos')->where('lido', false)->count();

        $ultimosContatos = DB::table('contatos')
            ->select('id', 'assunto', 'prioridade', 'lido', 'created_at')
            ->orderByDesc('created_at')->limit(5)->get();

        return view('admin.dashboard', compact(
            // bloco 1
            'totalCriancas', 'totalClasses', 'totalIgrejas',
            'checkinsHoje', 'checkinsMes',
            'criancasPorSexo', 'criancasPorClasse', 'checkinsSerie',
            // bloco 2
            'eventosAtivos', 'totalInscricoes', 'inscricoesMes',
            'receitaEstimada', 'proximosEventos',
            // bloco 3
            'totalProfessores', 'totalCoordenadores', 'escalasMes',
            'escalasPorStatus', 'proximasEscalas',
            // bloco 4
            'totalMaes', 'totalPais', 'cadastrosRecentes',
            'contatosNaoLidos', 'ultimosContatos'
        ));
    }
}
