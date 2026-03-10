@extends('perfil.layouts.base')

@section('titulo', 'Departamento de Mídia')

@section('conteudo')


<div class="max-w-6xl mx-auto pb-12 space-y-12">
    
    <div class="bg-slate-800 rounded-[2.5rem] p-8 text-white shadow-lg flex justify-between items-center overflow-hidden relative mt-10">

        <div class="relative z-10">
            <h1 class="text-3xl font-bold font-[Poppins]">Painel de Mídia</h1>
            <p class="text-slate-400 text-sm">Gerencie os alertas de chamada para o telão da igreja.</p>
        </div>

        <div class="flex gap-4 relative z-10">

            {{-- Pendentes --}}
            <div class="bg-slate-700/50 p-4 rounded-3xl text-center min-w-[110px]">
                <span class="block text-2xl font-black text-amber-400">
                    {{ $pendentesCount }}
                </span>
                <span class="text-[10px] uppercase font-bold tracking-widest text-slate-300">
                    Pendentes
                </span>
            </div>

            {{-- No Telão --}}
            <div class="bg-slate-700/50 p-4 rounded-3xl text-center min-w-[110px]">
                <span class="block text-2xl font-black text-blue-400">
                    {{ $noTelaoCount }}
                </span>
                <span class="text-[10px] uppercase font-bold tracking-widest text-slate-300">
                    No Telão
                </span>
            </div>

            {{-- Atendidas --}}
            <div class="bg-slate-700/50 p-4 rounded-3xl text-center min-w-[110px]">
                <span class="block text-2xl font-black text-emerald-400">
                    {{ $atendidasCount }}
                </span>
                <span class="text-[10px] uppercase font-bold tracking-widest text-slate-300">
                    Atendidas
                </span>
            </div>

        </div>

        <ion-icon name="megaphone-outline" class="absolute -right-8 -bottom-8 text-[12rem] text-white/5"></ion-icon>

    </div>

    @component('msg_feedback_session')
    @endcomponent

    <div class="space-y-4">
        <div class="flex items-center justify-between ml-4">
            <h2 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em]">Solicitações Pendentes</h2>
        </div>

        @if($pendentes->isEmpty())
            <div class="bg-white rounded-[2rem] p-12 text-center border-2 border-dashed border-slate-200">
                <ion-icon name="notifications-off-outline" class="text-5xl text-slate-200 mb-4"></ion-icon>
                <p class="text-slate-400 font-medium italic">Nenhuma chamada pendente.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-4">
                @foreach($pendentes as $chamada)
                    @php 
                        $isMenina = ($chamada->checkin->crianca->sexo == 'F' || $chamada->checkin->crianca->sexo_enum == 'Feminino'); 
                    @endphp
                    
                    <div class="bg-white rounded-[2rem] p-4 shadow-sm border border-slate-100 flex flex-col md:flex-row items-center gap-6 transition-all hover:shadow-md border-l-[6px] {{ $isMenina ? 'border-l-rose-400' : 'border-l-blue-400' }}">
                        
                        <div class="relative">
                            @if($chamada->checkin->crianca->foto)
                                <img src="{{ asset('storage/' . $chamada->checkin->crianca->foto) }}" class="w-20 h-20 rounded-[1.5rem] object-cover border-2 border-slate-100">
                            @else
                                <div class="w-20 h-20 rounded-[1.5rem] bg-slate-50 flex items-center justify-center text-slate-300 text-3xl border-2 border-slate-100">
                                    <ion-icon name="person"></ion-icon>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 text-center md:text-left">
                            <h3 class="text-lg font-bold text-slate-800">{{ $chamada->checkin->crianca->nome }}</h3>
                            <p class="text-xs text-slate-500">
                                Responsável: <span class="font-bold text-slate-700">{{ $chamada->checkin->mae->nome ?? $chamada->checkin->pai->nome }}</span>
                            </p>
                            <p class="text-[10px] text-amber-600 font-bold uppercase mt-2">Solicitado às {{ $chamada->created_at->format('H:i') }}</p>
                        </div>

                        <a href="{{ route('departamento.midia.chamadas.show', ['igreja' => $chamada->igreja, 'check_in' => $chamada->checkin, 'chamada' => $chamada]) }}" 
                           class="w-full md:w-auto px-8 py-4 bg-emerald-500 text-white rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-emerald-600 shadow-lg shadow-emerald-100 transition-all">
                            Lançar no Telão
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="space-y-4 pt-6">
        <div class="flex items-center gap-3 ml-4">
            <ion-icon name="time-outline" class="text-slate-400 text-xl"></ion-icon>
            <h2 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em]">Histórico Recente</h2>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50/50 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                    <tr>
                        <th class="px-8 py-4">Criança</th>
                        <th class="px-8 py-4">Responsável</th>
                        <th class="px-8 py-4">Horário</th>
                        <th class="px-8 py-4 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($realizados as $historico)
                        @php $isMeninaHist = ($historico->checkin->crianca->sexo == 'F' || $historico->checkin->crianca->sexo_enum == 'Feminino'); @endphp
                        <tr class="group hover:bg-slate-50/80 transition-colors">
                            <td class="px-8 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="font-bold {{ $isMeninaHist ? 'text-rose-600/60' : 'text-blue-600/60' }}">
                                        {{ $historico->checkin->crianca->nome }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-8 py-4 text-slate-500">
                                {{ $historico->checkin->mae->nome ?? $historico->checkin->pai->nome }}
                            </td>
                            <td class="px-8 py-4 text-slate-400 text-xs">
                                {{ $historico->updated_at->format('H:i') }}
                            </td>
                            <td class="px-8 py-4 text-right">
                                <a href="{{ route('departamento.midia.chamadas.show', ['igreja' => $historico->igreja, 'check_in' => $historico->checkin, 'chamada' => $historico]) }}" 
                                   class="text-[10px] font-black uppercase text-slate-400 hover:text-emerald-500 tracking-widest">
                                    Reexibir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-10 text-center text-slate-400 italic">Nenhum histórico disponível.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    setTimeout(function(){ window.location.reload(1); }, 30000);
</script>

<script>

    Echo.channel('painel-midia')
    .listen('NovaChamadaCriada', (e) => {

        console.log('Nova chamada recebida', e);

        // exemplo simples
        location.reload();

    });

</script>
@endsection