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

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold mb-4 text-gray-700">
                    <ion-icon name="close" class="text-red-600"></ion-icon>
                    Escalas não confirmadas
                </h2>

                @if($nao_confirmadas->isEmpty())
                    <p class="text-sm text-gray-500">Nenhuma escala não confirmada encontrada.</p>
                @else
                    <ul class="space-y-3">
                        @foreach($nao_confirmadas as $escala)
                            <li class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <a href="{{ route('perfil.coordenador.igreja.escala.show', ['coordenador'=> $coordenador, 'igreja' => $igreja, 'escala' => $escala, 'data' => $escala->dt_escala->format('Y-m-d'), 'culto_id' => $escala->culto->id]) }}"
                                               class="relative p-2 rounded-xl border border-gray-100 bg-white hover:border-blue-300 hover:shadow-sm transition-all text-center">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $escala->nome_hora }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Data: {{ $escala->dt_escala_formatado }}
                                        </p>
                                    </div>
                                </a>

                                <div>
                                    <p class="text-sm font-semibold text-gray-800">Prof. {{ $escala->professor->primeiro_nome }}</p>
                                    <p class="text-xs text-gray-500">{{ $escala->classe->nome }}</p>
                                </div>
                                <span class="text-xs px-2 py-1 rounded bg-red-100 text-red-600">
                                    {{ $escala->status_label }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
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