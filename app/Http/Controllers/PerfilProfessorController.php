<?php

namespace App\Http\Controllers;

use App\Enums\DiaSemana;
use App\Http\Requests\ProfessorRequest;
use App\Models\Escala;
use App\Models\Professor;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerfilProfessorController extends Controller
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
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Professor $professor)
    {
        $professor->load('classeAlunos');

        //exibir perfil do usuário logado professor
        return view('perfil.professor.show', ['professor' => $professor]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Professor $professor)
    {
        //formulario de editar
        return view('perfil.professor.edit', ['professor' => $professor]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProfessorRequest $request, Professor $professor)
    {
        //validação
        $dados = $request->validated();

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            // Remove foto antiga se existir
            if ($professor->foto && Storage::disk('public')->exists($professor->foto)) {
                Storage::disk('public')->delete($professor->foto);
            }
            // Armazena nova foto
            $dados['foto'] = $request->file('foto')->store('fotos_professores', 'public');
        }

        $professor->update($dados);

        return redirect()->route('perfil.professor.show', ['professor' => $professor])->with('success', 'Dados atualizados com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Professor $professor)
    {
        //
    }

    public function minhasEscalas(Request $request, Professor $professor) {
        
        $dataBase = $request->query('data') 
        ? Carbon::parse($request->query('data')) 
        : now();

        $inicioSemana = $dataBase->copy()->startOfWeek(); // segunda
        $fimSemana = $dataBase->copy()->endOfWeek(); // domingo

        $dias = collect(DiaSemana::cases());

        $escalas = Escala::with(['classe', 'culto'])
            ->where('professor_id', $professor->id)
            ->whereBetween('dt_escala', [$inicioSemana, $fimSemana])
            ->get()
            ->groupBy(function ($escala) {
                return $escala->dt_escala->toDateString();
            });
            
        return view('perfil.professor.escala.show', compact('professor', 'dias', 'escalas', 'inicioSemana', 'fimSemana'));
    }
}
