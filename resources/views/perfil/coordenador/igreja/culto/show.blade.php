@extends('perfil.layouts.base')

@section('titulo', 'Detalhes do Culto')

@section('conteudo')
<main class="max-w-5xl mx-auto px-4 pb-12 mt-24">
    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 mb-8">
        <div class="flex flex-col md:flex-row items-center gap-6">
            @if($culto->banner)
                <div class="w-32 h-32 rounded-2xl overflow-hidden shadow-md border-4 border-white">
                    <img src="{{ asset('storage/' . $culto->banner) }}" alt="Banner" class="w-full h-full object-cover">
                </div>
            @else
                <div class="w-32 h-32 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-400 border-4 border-white shadow-sm">
                    <ion-icon name="calendar" class="text-5xl"></ion-icon>
                </div>
            @endif

            <div class="flex-1 text-center md:text-left">
                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-[10px] font-black uppercase tracking-widest rounded-full">
                    Configurações do Culto
                </span>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight mt-2">{{ $culto->nome }}</h1>
                <p class="text-slate-500 font-medium">{{ $culto->descricao }}</p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('perfil.coordenador.igreja.culto.edit', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" 
                   class="p-3 bg-amber-100 text-amber-700 rounded-2xl hover:bg-amber-200 transition-all shadow-sm flex items-center gap-2 font-bold text-sm">
                    <ion-icon name="create"></ion-icon> Editar
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl">
                <ion-icon name="time"></ion-icon>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-slate-400 tracking-widest">Início Check-in</p>
                <p class="text-lg font-bold text-slate-700">{{ $culto->hr_inicio }}</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl">
                <ion-icon name="timer"></ion-icon>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-slate-400 tracking-widest">Fim Check-in</p>
                <p class="text-lg font-bold text-slate-700">{{ $culto->hr_fim }}</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl">
                <ion-icon name="calendar"></ion-icon>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-slate-400 tracking-widest">Dia da Semana</p>
                <p class="text-lg font-bold text-slate-700">{{ $culto->dia_semana_enum }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="text-lg font-black text-slate-700 flex items-center gap-2">
                <ion-icon name="people" class="text-blue-600"></ion-icon>
                Histórico de Check-ins
            </h2>
            <span class="px-3 py-1 bg-white border border-slate-200 text-slate-600 text-[10px] font-bold rounded-full shadow-sm">
                Total: {{ $culto->checkins->count() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-slate-400 tracking-widest">Criança</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-slate-400 tracking-widest text-center">Idade/Sexo</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-slate-400 tracking-widest">Responsável</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-slate-400 tracking-widest">Data/Hora</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($culto->checkins as $checkin)
                        <tr class="hover:bg-blue-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-700 block">{{ $checkin->crianca?->nome }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex flex-col gap-1 items-center">
                                    <span class="text-xs font-bold text-slate-500">{{ $checkin->crianca?->idade }} anos</span>
                                    <span class="px-2 py-0.5 {{ $checkin->crianca->sexo_enum == 'Feminino' ? 'bg-rose-100 text-rose-600' : 'bg-blue-100 text-blue-600' }} text-[9px] font-black uppercase rounded-full">
                                        {{ $checkin->crianca?->sexo_enum }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-slate-600 font-medium">
                                    <ion-icon name="person-circle" class="align-middle mr-1"></ion-icon>
                                    {{ $checkin->mae?->nome ?? $checkin->pai?->nome ?? 'Não informado' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold text-slate-500 block">
                                    {{ optional($checkin->created_at)->format('d/m/Y') }}
                                </span>
                                <span class="text-[10px] text-slate-400">{{ $checkin->created_at->format('H:i') }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <x-heroicon-s-qr-code class="text-5xl text-slate-200 mb-2"></x-heroicon-s-qr-code>
                                <p class="text-slate-400 font-medium">Nenhum check-in registrado para este culto.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8 flex flex-col md:flex-row items-center justify-between gap-4">
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
           class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-colors font-bold text-sm">
            <ion-icon name="arrow-back"></ion-icon> Voltar para Igreja
        </a>

        <form action="{{ route('perfil.coordenador.igreja.culto.destroy', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto ]) }}" 
              method="post" 
              onsubmit="return confirm('Tem certeza que deseja excluir permanentemente este culto?');">
            @csrf @method('DELETE')
            <button type="submit" class="px-6 py-3 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all rounded-2xl font-bold text-xs uppercase tracking-widest flex items-center gap-2">
                <ion-icon name="trash"></ion-icon> Excluir Culto
            </button>
        </form>
    </div>
</main>
@endsection