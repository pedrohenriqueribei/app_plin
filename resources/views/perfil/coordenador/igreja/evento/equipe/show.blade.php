@extends('perfil.layouts.base')

@section('titulo', $equipe->nome)

@section('conteudo')
<div class="max-w-5xl mx-auto mt-10 space-y-8 pb-20 px-4">
    <div class="bg-gradient-to-br from-indigo-600 via-indigo-700 to-indigo-900 rounded-3xl p-8 text-white shadow-2xl relative overflow-hidden">
        <div class="relative z-10 flex justify-between items-start">
            <div>
                <span class="bg-white/20 backdrop-blur-md text-[10px] uppercase tracking-[0.2em] px-3 py-1 rounded-full border border-white/30 font-bold">Painel da Equipe</span>
                <h1 class="text-4xl font-black mt-3 tracking-tight">{{ $equipe->nome }}</h1>
                <p class="mt-4 text-indigo-100 max-w-xl leading-relaxed opacity-90">{{ $equipe->descricao }}</p>
            </div>
            <a href="{{ route('perfil.coordenador.igreja.evento.equipe.edit', [$coordenador, $igreja, $evento, $equipe]) }}" 
               class="bg-white/10 hover:bg-white text-indigo-900 p-3 rounded-2xl backdrop-blur-md transition-all group shadow-lg">
                <ion-icon name="create" class="text-2xl group-hover:scale-110 transition-transform"></ion-icon>
            </a>
        </div>
        <div class="absolute -bottom-10 -right-10 w-64 h-64 bg-white/5 rounded-full blur-3xl"></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-black text-slate-800 flex items-center gap-3">
                    <span class="p-2 bg-slate-100 rounded-xl text-indigo-600 flex">
                        <ion-icon name="people"></ion-icon>
                    </span>
                    Membros da Equipe
                </h2>
                <span class="text-sm font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-lg">
                    {{ $equipe->integrantes->count() }} Total
                </span>
            </div>

            @if($equipe->integrantes->isEmpty())
                <div class="bg-white border-2 border-dashed border-slate-200 rounded-3xl p-12 text-center">
                    <ion-icon name="person-add-outline" class="text-5xl text-slate-200 mb-4"></ion-icon>
                    <p class="text-slate-400 font-medium">Nenhum integrante cadastrado nesta equipe.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($equipe->integrantes as $integrante)
                        <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100 hover:shadow-md transition-all group">
                            <div class="flex flex-col gap-5">
                                
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        @if($integrante->integrante?->foto)
                                            <img src="{{ asset('storage/' . $integrante->integrante->foto) }}" 
                                                alt="{{ $integrante->integrante->nome }}"
                                                class="h-12 w-12 rounded-2xl object-cover shadow-inner flex-shrink-0 border border-slate-100">
                                        @else
                                            <div class="h-12 w-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-black text-lg shadow-inner flex-shrink-0">
                                                {{ substr($integrante->integrante?->nome ?? '?', 0, 1) }}
                                            </div>
                                        @endif
                                        <div>
                                            <h3 class="font-bold text-slate-800 leading-tight">{{ $integrante->integrante?->nome ?? 'N/A' }}</h3>
                                            <span class="text-[10px] font-black uppercase tracking-wider text-indigo-400">
                                                {{ class_basename($integrante->integrante_type) }}
                                            </span>
                                        </div>
                                    </div>

                                    <form action="{{ route('perfil.coordenador.igreja.evento.equipe.integrantes.destroy', [$coordenador, $igreja, $evento, $equipe, $integrante]) }}" 
                                        method="POST" onsubmit="return confirm('Remover integrante?')">
                                        @csrf @method('DELETE')
                                        <button class="p-2 text-slate-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                            <ion-icon name="trash-outline" class="text-xl"></ion-icon>
                                        </button>
                                    </form>
                                </div>

                                <div class="relative w-full">
                                    <form method="POST" action="{{ route('perfil.coordenador.igreja.evento.equipe.integrantes.update', [$coordenador, $igreja, $evento, $equipe, $integrante]) }}">
                                        @csrf @method('PATCH')
                                        <label class="text-[9px] font-black uppercase tracking-widest text-slate-400 ml-1 mb-1 block">Atribuição / Tarefa</label>
                                        <div class="relative">
                                            <ion-icon name="create-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></ion-icon>
                                            <input 
                                                type="text" name="tarefa" value="{{ $integrante->tarefa }}"
                                                placeholder="Descreva o que este integrante fará..."
                                                class="w-full pl-10 pr-4 py-3 bg-slate-50 border-none rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 transition-all font-medium text-slate-600 shadow-inner"
                                                onblur="this.form.submit()"
                                            >
                                        </div>
                                    </form>
                                </div>

                                <div class="flex items-center justify-between bg-slate-50/50 p-2 rounded-2xl border border-slate-100/50">
                                    <div class="status-badge">
                                        @if(!$integrante->realizado)
                                            <form method="POST" action="{{ route('perfil.coordenador.igreja.evento.equipe.integrantes.marcar.concluido', [$coordenador, $igreja, $evento, $equipe, $integrante]) }}" title="Marcar Concluído">
                                                @csrf @method('PATCH')
                                                <button class="flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-100 text-amber-700 text-[10px] font-black hover:bg-amber-200 transition-colors uppercase tracking-tight">
                                                    <ion-icon name="time" class="text-sm"></ion-icon> Pendente
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('perfil.coordenador.igreja.evento.equipe.integrantes.marcar.nao.concluido', [$coordenador, $igreja, $evento, $equipe, $integrante]) }}" title="Desmarcar Concluído">
                                                @csrf @method('PATCH')
                                                <button class="flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-100 text-emerald-700 text-[10px] font-black hover:bg-emerald-200 transition-colors uppercase tracking-tight">
                                                    <ion-icon name="checkmark-circle" class="text-sm"></ion-icon> Concluído
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    @if($integrante->realizado && $integrante->dt_realizado)
                                        <div class="flex items-center gap-2 text-slate-500 bg-white px-3 py-1.5 rounded-lg border border-slate-100 shadow-sm">
                                            <ion-icon name="calendar-outline" class="text-indigo-400"></ion-icon>
                                            <span class="text-[11px] font-bold">{{ $integrante->dt_realizado->format('d/m/Y - H:i') }}</span>
                                        </div>
                                    @else
                                        <span class="text-[10px] font-bold text-slate-300 italic pr-3 leading-none">Aguardando conclusão</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:sticky lg:top-10 space-y-6">
            <h2 class="text-xl font-black text-slate-800">Novo Integrante</h2>
            <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100">
                <form action="{{ route('perfil.coordenador.igreja.evento.equipe.integrantes.store', [$coordenador, $igreja, $evento, $equipe]) }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Pessoa Selecionada</label>
                        <select name="integrante_id" id="integrante_id" class="w-full bg-slate-50 border-none p-4 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none appearance-none cursor-pointer">
                            <option value="">Selecione...</option>
                            <optgroup label="Professores" class="font-bold">
                                @foreach($professores as $professor)
                                    <option value="{{ $professor->id }}" data-type="App\Models\Professor">{{ $professor->nome }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Coordenadores" class="font-bold">
                                @foreach($coordenadores as $coordenador_item)
                                    <option value="{{ $coordenador_item->id }}" data-type="App\Models\Coordenador">{{ $coordenador_item->nome }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <input type="hidden" name="integrante_type" id="integrante_type">

                    <button type="submit" class="w-full bg-indigo-600 text-white font-black py-4 rounded-2xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all flex items-center justify-center gap-2 uppercase tracking-tighter">
                        <ion-icon name="add-circle" class="text-xl"></ion-icon>
                        Adicionar à Equipe
                    </button>
                </form>
            </div>

            <a href="{{ route('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                class="flex items-center justify-center gap-2 text-slate-400 hover:text-indigo-600 transition-colors font-bold text-xs uppercase tracking-widest">
                <ion-icon name="arrow-back-outline"></ion-icon> Painel do Evento
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const select = document.getElementById('integrante_id');
    const hidden = document.getElementById('integrante_type');
    const atualizarTipo = () => {
        const option = select.options[select.selectedIndex];
        hidden.value = option ? option.dataset.type : "";
    }
    select.addEventListener('change', atualizarTipo);
    window.addEventListener('load', atualizarTipo);
</script>
@endsection