@extends('perfil.layouts.base')

@section('titulo', 'Perfil Coordenador')

@section('conteudo')

<div class="max-w-6xl mx-auto space-y-6 pb-12">
    
    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-green-700 to-green-500"></div>
        <div class="px-8 pb-8">
            <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-16 gap-6">
                <div class="relative">
                    @if($coordenador->foto)
                        <img src="{{ asset('storage/' . $coordenador->foto) }}" alt="Foto" class="w-40 h-40 rounded-3xl object-cover border-4 border-white shadow-lg">
                    @else
                        <div class="w-40 h-40 rounded-3xl bg-gray-200 border-4 border-white shadow-lg flex items-center justify-center">
                            <ion-icon name="person" class="text-6xl text-gray-400"></ion-icon>
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left pb-2">
                    <h1 class="text-3xl font-bold text-gray-900 font-[Poppins]">{{ $coordenador->nome }}</h1>
                    <div class="flex items-center justify-center md:justify-start gap-2">
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full uppercase tracking-wider">
                            Coordenador de Ensino
                        </span>
                        @if($coordenador->igreja)
                            <p class="text-gray-500 font-medium">• {{ $coordenador->igreja->nome }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col items-center p-4 rounded-2xl border border-green-100 bg-green-50">
                    <span class="text-[10px] uppercase font-bold text-green-400 tracking-widest">Equipe</span>
                    <span class="text-3xl font-black text-green-700">{{ $igreja->professores()->ativos()->count() }}</span>
                    <span class="text-[10px] text-green-400 font-medium">Professores</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <ion-icon name="information-circle-outline" class="text-green-500"></ion-icon>
                    Informações Pessoais
                </h3>
                <div class="space-y-4 text-sm">
                    {{-- 
                        <div>
                            <p class="text-gray-400 font-medium uppercase text-[10px]">CPF</p>
                            <p class="text-gray-700 font-semibold">{{ $coordenador->cpf }}</p>
                        </div>
                    --}}
                    <div>
                        <p class="text-gray-400 font-medium uppercase text-[10px]">Função</p>
                        <p class="text-gray-700 font-semibold italic">{{ $coordenador->funcao }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 font-medium uppercase text-[10px]">E-mail</p>
                        <p class="text-gray-700 font-semibold italic">{{ $coordenador->email }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-400 font-medium uppercase text-[10px]">Telefone</p>
                            <p class="text-gray-700 font-semibold">{{ $coordenador->telefone }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 font-medium uppercase text-[10px]">Entrada</p>
                            <p class="text-gray-700 font-semibold text-xs">{{ $coordenador->dt_entrada_formatado ?? '---' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Área da Coordenação</h3>

                @if($coordenador->igreja->departamentoInfantil)
                    <a href="{{ route('perfil.coordenador.igreja.coordenacao.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="transition-transform duration-300 hover:scale-105 block" >
                        <div class="flex items-center gap-4 p-3 bg-pink-50 rounded-xl">
                            @if(isset($igreja->departamentoInfantil->logo))
                                <img src="{{ asset('storage/' . $igreja->departamentoInfantil->logo) }}" class="w-12 h-12 rounded-lg object-cover shadow-sm">
                            @else
                                <div class="w-12 h-12 bg-green-200 rounded-lg flex items-center justify-center text-green-600 font-bold">
                                    {{ substr($igreja->departamentoInfantil->nome, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <p class="text-sm font-bold text-gray-800">{{ $igreja->departamentoInfantil->nome }} - Coordenação</p>
                            </div>
                        </div>
                    </a>
                @else
                    <p class="text-sm text-gray-400 italic text-center py-4">Nenhum Departamento Infantil.</p>
                @endif

                @if($coordenador->igreja)
                    <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="transition-transform duration-300 hover:scale-105 block">
                    <div class="flex items-center gap-4 p-3 bg-blue-50 rounded-xl">
                        @if(isset($igreja->logo))
                            <img src="{{ asset('storage/' . $igreja->logo) }}" class="w-12 h-12 rounded-lg object-cover shadow-sm">
                        @else
                            <div class="w-12 h-12 bg-green-200 rounded-lg flex items-center justify-center text-green-600 font-bold">
                                {{ substr($igreja->nome, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-bold text-gray-800">{{ $igreja->nome }}</p>
                        </div>
                    </div>
                    </a>
                @else
                    <p class="text-sm text-gray-400 italic text-center py-4">Nenhuma igreja vinculada.</p>
                @endif
            </div>
        </div>

        
        <div class="lg:col-span-2 space-y-6">
            <div class="mb-6">
                <form action="{{ route('perfil.coordenador.show', $coordenador) }}" method="GET" class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <ion-icon name="search-outline" class="text-slate-400 text-xl group-focus-within:text-violet-500 transition-colors"></ion-icon>
                    </div>
                    
                    <input type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Buscar professor pelo nome..." 
                        class="block w-full pl-12 pr-4 py-4 bg-white border border-slate-100 rounded-[1.5rem] shadow-sm focus:ring-4 focus:ring-violet-100 focus:border-violet-200 outline-none transition-all text-slate-600 font-medium">
                    
                    @if(request('search'))
                        <a href="{{ route('perfil.coordenador.show', $coordenador) }}" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-red-500">
                            <ion-icon name="close-circle" class="text-xl"></ion-icon>
                        </a>
                    @endif
                </form>
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <ion-icon name="people-outline" class="text-green-500"></ion-icon>
                        Professores sob Supervisão
                    </h3>
                    <a href="{{ route('perfil.coordenador.professor.create', ['coordenador' => $coordenador]) }}" 
                       class="text-xs bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-lg transition-colors flex items-center gap-1">
                        <ion-icon name="add-outline"></ion-icon> NOVO PROFESSOR
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead>
                            <tr class="text-left text-[10px] uppercase tracking-widest text-gray-400">
                                <th class="pb-3 font-semibold">Professor</th>
                                <th class="pb-3 font-semibold">Turmas Designadas</th>
                                <th class="pb-3 text-right font-semibold">Gestão</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($professores as $professor)
                                <tr class="group hover:bg-gray-50/50 transition-colors">
                                    <td class="py-4">
                                        <div class="flex items-center gap-3">
                                            @if($professor->foto)
                                                <img src="{{ asset('storage/' . $professor->foto) }}" class="w-10 h-10 rounded-full object-cover">
                                            @else
                                                <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 text-xs">
                                                    {{ substr($professor->nome, 0, 1) }}
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ route('perfil.coordenador.professor.show', ['coordenador' => $coordenador, 'professor' => $professor]) }}" 
                                                   class="text-sm font-bold text-gray-700 group-hover:text-green-600 transition-colors leading-none block">
                                                    {{ $professor->nome }}
                                                    @if($professor->apoio)
                                                        <span class=" bottom-0 left-1/2 -translate-x-1/2 
                                                                    bg-yellow-300 text-yellow-900 text-[10px] font-bold 
                                                                    px-2 py-0.5 rounded-full shadow-md z-20">
                                                            Apoio
                                                        </span>
                                                    @endif
                                                </a>
                                                <span class="text-[10px] text-gray-400">{{ $professor->email }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-xs text-gray-600">
                                        @forelse($professor->classeAlunos as $classe)
                                            <span class="inline-block bg-gray-100 rounded px-2 py-0.5 mb-1">{{ $classe->nome }}</span>
                                        @empty
                                            <span class="text-gray-300 italic">Sem turmas</span>
                                        @endforelse
                                    </td>
                                    <td class="py-4 text-right">
                                        <a href="{{ route('perfil.coordenador.professor.edit', ['coordenador' => $coordenador, 'professor' => $professor]) }}" 
                                           class="inline-flex items-center gap-1 px-3 py-1 bg-amber-50 text-amber-600 rounded-md text-xs font-bold hover:bg-amber-100 transition-colors">
                                            <ion-icon name="create-outline"></ion-icon> EDITAR
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-10 text-center text-gray-400 text-sm italic">Nenhum professor cadastrado nesta igreja.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- LINKS DE PAGINAÇÃO --}}
            <div class="mt-8">
                {{ $professores->withQueryString()->links() }}
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 p-6 bg-gray-50 rounded-2xl border border-gray-200 border-dashed">
                <div class="flex items-center gap-6">
                    <a href="{{ route('perfil.coordenador.form.password', ['coordenador' => $coordenador]) }}" class="text-sm font-bold text-orange-600 hover:text-orange-700 flex items-center gap-1">
                        <ion-icon name="lock-closed-outline"></ion-icon> Alterar Senha
                    </a>
                    <a href="{{ route('perfil.coordenador.edit', ['coordenador' => $coordenador]) }}" class="text-sm font-bold text-green-600 hover:text-green-700 flex items-center gap-1">
                        <ion-icon name="create-outline"></ion-icon> Editar Perfil
                    </a>
                </div>
                
                <form action="{{ route('perfil.coordenador.destroy', ['coordenador' => $coordenador]) }}" method="POST">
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