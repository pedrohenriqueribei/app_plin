@extends('perfil.layouts.base')

@section('titulo', $equipe->nome)

@section('conteudo')
<div class="max-w-4xl mx-auto mt-10 space-y-8 pb-20">
    <div class="bg-gradient-to-r from-indigo-700 to-indigo-900 rounded-2xl p-8 text-white shadow-xl">
        <div class="flex justify-between items-start">
            <div>
                <span class="bg-indigo-500/30 text-xs uppercase tracking-widest px-3 py-1 rounded-full border border-white/20">Equipe</span>
                <h1 class="text-4xl font-black mt-2">{{ $equipe->nome }}</h1>
                <p class="mt-4 text-indigo-100 max-w-xl">{{ $equipe->descricao }}</p>
            </div>
            <a href="{{ route('perfil.coordenador.igreja.evento.equipe.edit', [$coordenador, $igreja, $evento, $equipe]) }}" 
               class="bg-white/10 hover:bg-white/20 p-2 rounded-lg backdrop-blur-sm transition">
                <ion-icon name="create" class="text-2xl"></ion-icon>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-4">
            <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <ion-icon name="person-add-outline"></ion-icon> Membros da Equipe
            </h2>

            @if($equipe->integrantes->isEmpty())
                <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl p-10 text-center">
                    <p class="text-gray-500">Nenhum integrante cadastrado ainda.</p>
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">#</th>
                                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">Nome</th>
                                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase text-right">Ação</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($equipe->integrantes as $integrante)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-400">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-800">{{ $integrante->integrante?->nome ?? 'N/A' }}</div>
                                        <div class="text-xs text-indigo-500 font-medium tracking-wide uppercase">
                                            {{ class_basename($integrante->integrante_type) }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="{{ route('perfil.coordenador.igreja.evento.equipe.integrantes.destroy', [$coordenador, $igreja, $evento, $equipe, $integrante]) }}" 
                                              method="POST" onsubmit="return confirm('Remover integrante?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-400 hover:text-red-600 transition p-1">
                                                <ion-icon name="remove-circle" class="text-2xl"></ion-icon>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="space-y-4">
            <h2 class="text-xl font-bold text-gray-800">Novo Integrante</h2>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <form action="{{ route('perfil.coordenador.igreja.evento.equipe.integrantes.store', [$coordenador, $igreja, $evento, $equipe]) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Selecione uma Pessoa</label>
                        <select name="integrante_id" id="integrante_id" class="w-full border p-3 rounded-lg bg-gray-50 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="">Selecione</option>
                            <optgroup label="Professores">
                                @foreach($professores as $professor)
                                    <option value="{{ $professor->id }}" data-type="App\Models\Professor">{{ $professor->nome }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Coordenadores">
                                @foreach($coordenadores as $coordenador_item)
                                    <option value="{{ $coordenador_item->id }}" data-type="App\Models\Coordenador">{{ $coordenador_item->nome }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <input type="hidden" name="integrante_type" id="integrante_type">

                    <button type="submit" class="w-full bg-emerald-600 text-white font-bold py-3 rounded-lg shadow-md hover:bg-emerald-700 transition">
                        Adicionar à Equipe
                    </button>
                </form>
            </div>
        </div>
    </div>

    <a href="{{ route('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
        class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-colors font-bold text-sm">
        <ion-icon name="arrow-back-outline"></ion-icon> Voltar para Evento
    </a>
</div>
@endsection

@section('scripts')
<script>
    const select = document.getElementById('integrante_id');
    const hidden = document.getElementById('integrante_type');
    const atualizarTipo = () => hidden.value = select.options[select.selectedIndex].dataset.type;
    select.addEventListener('change', atualizarTipo);
    window.addEventListener('load', atualizarTipo);
</script>
@endsection