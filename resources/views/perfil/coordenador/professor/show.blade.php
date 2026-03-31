@extends('perfil.layouts.base')

@section('titulo', 'Perfil do Professor')

@section('conteudo')

<div class="max-w-5xl mx-auto space-y-8 pb-12">

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-emerald-600 to-teal-500"></div>
        <div class="px-8 pb-8">
            <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-16 gap-6">
                <div class="relative w-40 h-40">
                    @if($professor->foto)
                        <img src="{{ asset('storage/' . $professor->foto) }}" class="w-full h-full rounded-3xl object-cover border-4 border-white shadow-lg">
                    @else
                        <div class="w-full h-full rounded-3xl bg-gray-100 border-4 border-white shadow-lg flex items-center justify-center text-gray-400">
                            <ion-icon name="person" class="text-6xl"></ion-icon>
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left pb-2">
                    <h1 class="text-3xl font-bold text-slate-800 font-[Poppins]">{{ $professor->nome }}</h1>
                    <p class="text-emerald-600 font-medium italic">Perfil: Professor(a)</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center text-center">
            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Escalas Realizadas</h4>
            <span class="text-3xl font-bold text-slate-700">{{ $professor->total_escalas }}</span>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center text-center">
            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Faltas</h4>
            <span class="text-3xl font-bold text-red-500">{{ $professor->total_faltas }}</span>
        </div>
        
        @php
            $percentual = $professor->percentual_presenca;
            [$corTexto, $corFundo] = match (true) {
                $percentual >= 70 => ['text-emerald-700', 'bg-emerald-50'],
                $percentual >= 50 => ['text-amber-600', 'bg-amber-50'],
                default => ['text-red-700', 'bg-red-50'],
            };
        @endphp
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center text-center">
            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Presença</h4>
            <span class="text-3xl font-bold {{ $corTexto }} {{ $corFundo }} px-4 py-1 rounded-xl">{{ $percentual }}%</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-6">Informações Pessoais</h3>
            <div class="space-y-4 text-sm">
                <p class="flex justify-between border-b border-gray-50 pb-2"><span class="text-slate-400">Email:</span> <span class="font-medium text-slate-700">{{ $professor->email }}</span></p>
                <p class="flex justify-between border-b border-gray-50 pb-2"><span class="text-slate-400">Telefone:</span> <span class="font-medium text-slate-700">{{ $professor->telefone }}</span></p>
                <p class="flex justify-between border-b border-gray-50 pb-2"><span class="text-slate-400">Nascimento:</span> <span class="font-medium text-slate-700">{{ $professor->dt_nascimento_formatado }}</span></p>
                <p class="flex justify-between border-b border-gray-50 pb-2"><span class="text-slate-400">Data Entrada:</span> <span class="font-medium text-slate-700">{{ $professor->dt_entrada_formatado ?? '—' }}</span></p>
                @if($professor->dt_saida)
                    <p class="flex justify-between border-b border-gray-50 pb-2"><span class="text-slate-400">Data Saída:</span> <span class="font-medium text-slate-700">{{ $professor->dt_saida_formatado ?? '—' }}</span></p>
                @endif
                <p class="flex justify-between border-b border-gray-50 pb-2"><span class="text-slate-400">Sexo:</span> <span class="font-medium text-slate-700">{{ $professor->sexo_enum ?? '—' }}</span></p>
                <div>
                    <p class="text-gray-400 font-medium uppercase text-[10px]">Função em Sala</p>

                    @if($professor->apoio)
                        <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-bold bg-yellow-100 text-yellow-700 rounded-lg">
                            <ion-icon name="people-outline"></ion-icon>
                            Professor de Apoio
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-bold bg-purple-100 text-purple-700 rounded-lg">
                            <ion-icon name="school-outline"></ion-icon>
                            Professor Titular
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-6">Vínculo com Igreja</h3>
            <div class="flex items-center gap-4">
                @if(isset($professor->igreja->logo))
                    <img src="{{ asset('storage/' . $professor->igreja->logo) }}" class="w-16 h-16 rounded-2xl object-cover shadow-sm">
                @endif
                <div>
                    <h4 class="font-bold text-slate-800">{{ $professor->igreja->nome }}</h4>
                    <a href="{{ route('perfil.coordenador.igreja.show', [ 'coordenador' => $coordenador, 'igreja' => $professor->igreja]) }}" class="text-emerald-600 text-xs font-bold uppercase tracking-wide hover:underline">Ver Detalhes</a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-black text-slate-800 flex items-center gap-2">
                <span class="flex items-center justify-center w-8 h-8 bg-amber-100 text-amber-600 rounded-lg">
                    <x-heroicon-o-clipboard />
                </span>
                Tarefas Pendentes
            </h2>
            @if(!$tarefas->isEmpty())
                <span class="px-3 py-1 bg-slate-100 text-slate-500 text-[10px] font-black uppercase rounded-full tracking-widest">
                    {{ $tarefas->count() }} pendência(s)
                </span>
            @endif
        </div>

        @if($tarefas->isEmpty())
            <div class="bg-emerald-50 border border-emerald-100 p-8 rounded-3xl flex flex-col items-center text-center">
                <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center text-3xl mb-4">
                    🎉
                </div>
                <h3 class="font-bold text-emerald-900">Tudo em dia!</h3>
                <p class="text-emerald-600/80 text-sm font-medium">Você não possui tarefas pendentes para os próximos eventos.</p>
            </div>
        @else
            <div class="grid gap-4">
                @foreach($tarefas as $tarefa)
                    <div class="group bg-white rounded-3xl p-5 shadow-sm border border-slate-100 hover:shadow-md hover:border-indigo-100 transition-all">
                        <div class="flex items-center justify-between gap-4">
                            
                            <div class="flex items-start gap-4">
                                <div class="mt-1 w-2 h-2 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.6)] animate-pulse"></div>
                                
                                <div>
                                    <h3 class="font-black text-slate-800 leading-tight group-hover:text-indigo-600 transition-colors">
                                        {{ $tarefa->tarefa ?? 'Colaboração Geral' }}
                                    </h3>
                                    
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2">
                                        <div class="flex items-center gap-1.5 text-xs font-bold text-slate-400">
                                            <ion-icon name="people" class="text-indigo-400"></ion-icon>
                                            {{ $tarefa->equipe->nome ?? 'Sem Equipe' }}
                                        </div>
                                        <div class="flex items-center gap-1.5 text-xs font-bold text-slate-400">
                                            <ion-icon name="calendar" class="text-indigo-400"></ion-icon>
                                            {{ $tarefa->equipe->evento->nome ?? 'Evento não identificado' }}
                                        </div>
                                    </div>                                        
                                </div>
                            </div>

                            <a href="{{ route('perfil.coordenador.igreja.evento.show', [$coordenador, $igreja, $tarefa->equipe->evento]) }}" 
                            class="flex-shrink-0 w-10 h-10 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                <ion-icon name="basketball" class="text-xl"></ion-icon>
                            </a>

                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-50">
            <h3 class="text-lg font-bold text-slate-800">Turmas Vinculadas</h3>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                <tr>
                    <th class="p-4">Foto</th>
                    <th class="p-4">Nome da Turma</th>
                    <th class="p-4">Incluído em</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($professor->classeAlunos as $classe)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4">
                            <img src="{{ asset('storage/' . $classe->foto) }}" class="w-10 h-10 rounded-lg object-cover">
                        </td>
                        <td class="p-4 font-bold text-slate-700">{{ $classe->nome }}</td>
                        <td class="p-4 text-slate-500">{{ $classe->pivot->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-8 text-center text-slate-400 italic">Nenhuma turma vinculada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-center gap-4 pt-4">
        <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" class="px-8 py-3 bg-slate-100 text-slate-600 rounded-2xl font-bold hover:bg-slate-200 transition-all">Voltar</a>
        <a href="{{ route('perfil.coordenador.professor.edit', ['coordenador' => $coordenador, 'professor' => $professor]) }}" class="px-8 py-3 bg-emerald-500 text-white rounded-2xl font-bold hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-200">Editar Perfil</a>
    </div>

</div>

@endsection