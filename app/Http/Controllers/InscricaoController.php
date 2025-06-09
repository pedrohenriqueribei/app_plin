<?php

namespace App\Http\Controllers;

use App\Http\Requests\InscricaoRequest;
use App\Models\Inscricao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InscricaoController extends Controller
{
    public function index()
    {
        $inscricoes = Inscricao::with(['evento', 'crianca', 'igreja', 'mae', 'pai'])->latest()->paginate(10);
        return view('perfil.coordenador.igreja.inscricao.index', compact('inscricoes'));
    }

    public function create()
    {
        return view('perfil.coordenador.igreja.inscricao.create');
    }

    public function store(InscricaoRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('comprovante')) {
            $data['comprovante'] = $request->file('comprovante')->store('comprovantes', 'public');
        }

        Inscricao::create($data);

        return redirect()->route('perfil.coordenador.igreja.inscricao.index')->with('success', 'Inscrição criada com sucesso.');
    }

    public function show(Inscricao $inscricao)
    {
        return view('perfil.coordenador.igreja.inscricao.show', compact('inscricao'));
    }

    public function edit(Inscricao $inscricao)
    {
        return view('perfil.coordenador.igreja.inscricao.edit', compact('inscricao'));
    }

    public function update(InscricaoRequest $request, Inscricao $inscricao)
    {
        $data = $request->validated();

        if ($request->hasFile('comprovante')) {
            // Apaga o antigo se existir
            if ($inscricao->comprovante) {
                Storage::disk('public')->delete($inscricao->comprovante);
            }

            $data['comprovante'] = $request->file('comprovante')->store('comprovantes', 'public');
        }

        $inscricao->update($data);

        return redirect()->route('perfil.coordenador.igreja.inscricao.index')->with('success', 'Inscrição atualizada com sucesso.');
    }

    public function destroy(Inscricao $inscricao)
    {
        if ($inscricao->comprovante) {
            Storage::disk('public')->delete($inscricao->comprovante);
        }

        $inscricao->delete();

        return redirect()->route('perfil.coordenador.igreja.inscricao.index')->with('success', 'Inscrição removida.');
    }
}
