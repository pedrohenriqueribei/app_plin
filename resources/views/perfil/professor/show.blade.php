@extends('perfil.layouts.base')

@section('titulo', 'Perfil Professor')

@section('conteudo')

<div class="max-w-5xl mx-auto space-y-6 pb-12">
    
    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-purple-600 to-purple-400"></div>
        <div class="px-8 pb-8">
            <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-16 gap-6">
                <div class="relative">
                    @if($professor->foto)
                        <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto" class="w-40 h-40 rounded-3xl object-cover border-4 border-white shadow-lg">
                    @else
                        <div class="w-40 h-40 rounded-3xl bg-gray-200 border-4 border-white shadow-lg flex items-center justify-center">
                            <ion-icon name="person" class="text-6xl text-gray-400"></ion-icon>
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left pb-2">
                    <h1 class="text-3xl font-bold text-gray-900 font-[Poppins]">{{ $professor->nome }}</h1>
                    <p class="text-purple-600 font-medium">Professor • {{ $professor->igreja->nome }}</p>
                </div>

                @php
                    $percentual = $professor->percentual_presenca;
                    $cores = match (true) {
                        $percentual >= 70 => 'bg-green-100 text-green-700 border-green-200',
                        $percentual >= 50 => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                        default => 'bg-red-100 text-red-700 border-red-200',
                    };
                @endphp
                <div class="flex flex-col items-center p-4 rounded-2xl border {{ $cores }}">
                    <span class="text-xs uppercase font-bold tracking-wider">Presença</span>
                    <span class="text-3xl font-black">{{ $percentual }}%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <ion-icon name="information-circle-outline" class="text-purple-500"></ion-icon>
                    Dados Pessoais
                </h3>
                <div class="space-y-4 text-sm">
                    {{-- <div>
                        <p class="text-gray-400 font-medium uppercase text-[10px]">CPF</p>
                        <p class="text-gray-700 font-semibold">{{ $professor->cpf }}</p>
                    </div>
                     --}}
                    <div>
                        <p class="text-gray-400 font-medium uppercase text-[10px]">E-mail</p>
                        <p class="text-gray-700 font-semibold">{{ $professor->email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 font-medium uppercase text-[10px]">Telefone</p>
                        <p class="text-gray-700 font-semibold">{{ $professor->telefone }}</p>
                    </div>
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
                    <div class="grid grid-cols-2 gap-4">
                        {{--  
                            <div>
                                <p class="text-gray-400 font-medium uppercase text-[10px]">Estado Civil</p>
                                <p class="text-gray-700 font-semibold">{{ $professor->estado_civil_enum }}</p>
                            </div>
                            --}}
                        <div>
                            <p class="text-gray-400 font-medium uppercase text-[10px]">Sexo</p>
                            <p class="text-gray-700 font-semibold">{{ $professor->sexo_enum }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 font-medium uppercase text-[10px]">Nascimento</p>
                            <p class="text-gray-700 font-semibold">{{ $professor->dt_nascimento_formatado }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- AGENDA -->
            <a href="{{ route('perfil.professor.igreja.agenda.index', ['professor' => $professor, 'igreja' => $professor->igreja->id ]) }}" 
               class="flex items-center justify-between w-full p-4 bg-yellow-500 text-white rounded-2xl shadow-purple-200 shadow-lg hover:bg-blue-700 transition-all group">
                <span class="font-bold">Agenda Ministerial</span>
                <ion-icon name="arrow-forward" class="text-xl group-hover:translate-x-1 transition-transform"></ion-icon>
            </a>

            <!--MINHAS ESCALAS-->
            <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor]) }}" 
               class="flex items-center justify-between w-full p-4 bg-purple-600 text-white rounded-2xl shadow-purple-200 shadow-lg hover:bg-green-400 transition-all group">
                <span class="font-bold">Minhas Escalas</span>
                <ion-icon name="arrow-forward" class="text-xl group-hover:translate-x-1 transition-transform"></ion-icon>
            </a>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <ion-icon name="school-outline" class="text-purple-500"></ion-icon>
                    Minhas Classes
                </h3>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead>
                            <tr class="text-left text-[10px] uppercase tracking-widest text-gray-400">
                                <th class="pb-3 font-semibold">Turma</th>
                                <th class="pb-3 font-semibold">Faixa Etária</th>
                                <th class="pb-3 text-right font-semibold">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($professor->classeAlunos as $classe)
                                <tr class="group">
                                    <td class="py-4">
                                        <div class="flex items-center gap-3">
                                            @if($classe->foto)
                                                <img src="{{ asset('storage/' . $classe->foto) }}" class="w-10 h-10 rounded-lg object-cover">
                                            @else
                                                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                                                    <ion-icon name="images-outline"></ion-icon>
                                                </div>
                                            @endif
                                            <span class="text-sm font-bold text-gray-700 group-hover:text-purple-600 transition-colors">{{ $classe->nome }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span class="text-xs bg-purple-50 text-purple-600 px-2 py-1 rounded-md font-medium">
                                            {{ $classe->idade_min }} a {{ $classe->idade_max }} anos
                                        </span>
                                    </td>
                                    <td class="py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="#" class="text-gray-400 hover:text-purple-600 transition-colors"><ion-icon name="eye" class="text-lg"></ion-icon></a>
                                            <a href="#" class="text-gray-400 hover:text-gray-600 transition-colors"><ion-icon name="create" class="text-lg"></ion-icon></a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-gray-400 text-sm">Nenhuma classe vinculada.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-black text-slate-800 flex items-center gap-2">
                        <span class="flex items-center justify-center w-8 h-8 bg-amber-100 text-amber-600 rounded-lg">
                            <ion-icon name="clipboard-outline"></ion-icon>
                        </span>
                        Minhas Tarefas Pendentes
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
                                                    <ion-icon name="people-outline" class="text-indigo-400"></ion-icon>
                                                    Equipe: {{ $tarefa->equipe->nome ?? 'Sem Equipe' }}
                                                </div>
                                                <div class="flex items-center gap-1.5 text-xs font-bold text-slate-400">
                                                    <ion-icon name="calendar-outline" class="text-indigo-400"></ion-icon>
                                                    Evento: {{ $tarefa->equipe->evento->nome ?? 'Evento não identificado' }} - 
                                                    Data: {{ $tarefa->equipe->evento->dt_inicio_formatado }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <a href="{{ route('perfil.professor.igreja.evento.show', ['professor' => $professor, 'igreja' => $professor->igreja, 'evento' => $tarefa->equipe->evento]) }}" 
                                    class="flex-shrink-0 w-10 h-10 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                        <ion-icon name="basketball" class="text-xl"></ion-icon>
                                    </a>

                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 p-4 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                <div class="flex gap-4">
                    <a href="{{ route('perfil.professor.form.password', ['professor' => $professor]) }}" class="text-sm font-bold text-orange-600 hover:text-orange-700 flex items-center gap-1">
                        <ion-icon name="key-outline"></ion-icon> Alterar Senha
                    </a>
                    <a href="{{ route('perfil.professor.edit', ['professor' => $professor]) }}" class="text-sm font-bold text-purple-600 hover:text-purple-700 flex items-center gap-1">
                        <ion-icon name="create-outline"></ion-icon> Editar Perfil
                    </a>
                </div>
                
                <form action="{{ route('perfil.professor.destroy', ['professor' => $professor]) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Excluir conta permanentemente?')" class="text-xs font-medium text-red-400 hover:text-red-600 transition-colors">
                        Desativar Conta
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection