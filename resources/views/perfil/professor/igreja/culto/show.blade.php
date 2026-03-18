
@extends('perfil.layouts.base')

@section('titulo', 'Detalhes do Culto')

@section('conteudo')

<main class="max-w-4xl mx-auto mt-8 mb-20 px-4">
    
    {{-- Botão Voltar --}}
    <div class="mb-6">
        <a href="{{ route('perfil.professor.igreja.agenda.index', [$professor, $igreja]) }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-blue-600 transition-colors font-bold text-xs uppercase tracking-widest">
            <x-heroicon-o-arrow-left class="w-4 h-4" />
            Voltar
        </a>
    </div>

    {{-- Header do Culto --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden mb-8">
        <div class="p-8 md:p-12 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-[1.5rem] flex items-center justify-center shadow-inner">
                    <x-heroicon-o-building-library class="w-8 h-8" />
                </div>
                <div>
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-black rounded-full uppercase tracking-wider">Culto </span>
                    <h1 class="text-3xl font-black text-slate-800 mt-1 font-[Poppins]">{{ $culto->nome }}</h1>
                    <h2 class="text-1xl text-slate-500 mt-1 font-[Poppins]">Data: {{ \Carbon\Carbon::parse($data)->format('d/m/Y') }}</h2>
                </div>
            </div>
            
            <div class="flex flex-col items-center md:items-end px-6 py-3 bg-slate-50 rounded-2xl border border-slate-100">
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Horário de Início</span>
                <span class="text-2xl font-black text-slate-700">{{ $culto->hr_inicio }}</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Coluna da Esquerda: Informações Gerais --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                <h3 class="text-sm font-black text-slate-800 mb-6 flex items-center gap-2 uppercase tracking-widest">
                    <x-heroicon-o-information-circle class="w-5 h-5 text-blue-500" />
                    Sobre o Culto
                </h3>
                
                <ul class="space-y-6">
                    <li class="flex flex-col gap-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Dia da Semana</span>
                        <span class="text-sm font-bold text-slate-700">{{ $culto->dia_semana_enum }}</span>
                    </li>
                    <li class="flex flex-col gap-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Frequência</span>
                        <span class="text-sm font-bold text-slate-700 italic">Semanal</span>
                    </li>
                    <li class="flex flex-col gap-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Local</span>
                        <span class="text-sm font-bold text-slate-700">{{ $igreja->nome }}</span>
                    </li>
                </ul>
            </div>

            <div class="p-6 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-[2rem] text-white shadow-lg shadow-blue-200">
                <x-heroicon-o-bell-alert class="w-8 h-8 mb-4 text-blue-200" />
                <h4 class="font-bold text-lg leading-tight">Lembrete importante</h4>
                <p class="text-blue-100 text-xs mt-2 leading-relaxed opacity-80">
                    Sua presença é fundamental para o bom andamento do ministério infantil. Em caso de imprevistos, avise seu coordenador.
                </p>
            </div>
        </div>

        {{-- Coluna da Direita: Escala completa --}}
        <div class="lg:col-span-2">
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-sm font-black text-slate-800 flex items-center gap-2 uppercase tracking-widest">
                        <x-heroicon-o-users class="w-5 h-5 text-emerald-500" />
                        Equipe Escalada
                    </h3>
                    <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-black rounded-full">
                        {{ $escalas->count() }} PROFESSORES
                    </span>
                </div>

                <div class="space-y-4">
                    @forelse($escalas as $escalaItem)
                        <div class="group flex items-center justify-between p-4 rounded-2xl border border-slate-50 hover:border-blue-100 hover:bg-blue-50/30 transition-all">
                            <div class="flex items-center gap-4">
                                {{-- Foto / Avatar --}}
                                <div class="relative">
                                    @if($escalaItem->professor->foto)
                                        <img src="{{ asset('storage/' . $escalaItem->professor->foto) }}" class="w-12 h-12 rounded-xl object-cover border-2 border-white shadow-sm">
                                    @else
                                        <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400">
                                            <x-heroicon-s-user class="w-6 h-6" />
                                        </div>
                                    @endif
                                    
                                    {{-- Status Dot --}}
                                    <div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-white 
                                        {{ $escalaItem->status->value === 'confirmado' ? 'bg-emerald-500' : 'bg-amber-400' }}">
                                    </div>
                                </div>

                                <div>
                                    <h5 class="text-sm font-bold text-slate-700">{{ $escalaItem->professor->nome }}</h5>
                                    <p class="text-[10px] font-medium text-slate-400 uppercase tracking-tighter">
                                        Classe: <span class="text-blue-500 font-bold">{{ $escalaItem->classe->nome }}</span>
                                    </p>
                                    <p class="text-[10px] font-medium text-slate-400 uppercase tracking-tighter">
                                        Apoio: {{ $escalaItem->professor_apoio->primeiro_nome ?? '' }}
                                    </p>
                                    @if($escalaItem->professor == $professor)
                                        <a href="{{ route('perfil.professor.escala.turma.show', ['professor' => $professor, 'escala' => $escalaItem]) }}" class="flex items-center gap-2 px-4 py-2 border-blue-700 bg-sky-100 text-blue-700 font-semibold rounded-lg hover:bg-blue-300 transition">Ver minha turma</a>
                                    @endif
                                </div>
                            </div>

                            <div class="text-right">
                                <span class="text-[9px] font-black uppercase tracking-widest 
                                    {{ $escalaItem->status->value === 'confirmado' ? 'text-emerald-500' : 'text-amber-500' }}">
                                    {{ $escalaItem->status_label }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <p class="text-slate-400 text-sm italic font-medium">Nenhum professor escalado para este culto ainda.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</main>

@endsection