@extends('perfil.layouts.base')

@section('titulo', 'ALERTA - ' . ($chamada->checkin->mae->nome ?? $chamada->checkin->pai->nome))

@section('conteudo')

<main class="fixed inset-0 min-h-screen bg-slate-900 flex items-center justify-center p-4 lg:p-8 overflow-hidden z-[9999]">

    <div class="w-full max-w-6xl">
        <div class="bg-white rounded-[4rem] shadow-[0_0_150px_rgba(0,0,0,0.5)] overflow-hidden flex flex-col md:flex-row items-stretch border-[15px] border-amber-400">
            
            <div class="bg-slate-50 p-8 lg:p-12 flex flex-col items-center justify-center text-center md:w-1/3 border-b md:border-b-0 md:border-r-4 border-slate-100">
                <div class="relative">
                    @if($chamada->checkin->crianca->foto)
                        <img src="{{ asset('storage/' . $chamada->checkin->crianca->foto) }}" 
                             class="w-48 h-48 lg:w-64 lg:h-64 rounded-[3rem] object-cover shadow-2xl border-8 border-white">
                    @else
                        <div class="w-48 h-48 lg:w-64 lg:h-64 rounded-[3rem] bg-slate-200 flex items-center justify-center text-slate-400 text-7xl">
                            <ion-icon name="person"></ion-icon>
                        </div>
                    @endif
                    
                    @php
                        $isMenina = ($chamada->checkin->crianca->sexo == 'F' || $chamada->checkin->crianca->sexo_enum == 'Feminino');
                    @endphp
                    <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 px-6 py-2 rounded-2xl shadow-xl text-white font-black uppercase tracking-widest text-sm {{ $isMenina ? 'bg-rose-500' : 'bg-blue-500' }}">
                        {{ $chamada->checkin->crianca->nome }}
                    </div>
                </div>
            </div>

            <div class="flex-1 p-8 lg:p-16 flex flex-col justify-center bg-white relative">
                <div class="space-y-6 lg:space-y-10 relative z-10">
                    <h1 class="text-4xl lg:text-6xl font-black text-slate-800 leading-tight font-[Poppins]">
                        <span class="text-amber-500 block mb-2">{{ $chamada->checkin->mae->nome ?? $chamada->checkin->pai->nome }},</span>
                        Favor comparecer à sala:
                    </h1>

                    <div class="flex items-center gap-6 bg-slate-800 p-6 lg:p-10 rounded-[2.5rem] text-white shadow-2xl">
                        <div class="w-16 h-16 lg:w-24 lg:h-24 bg-emerald-500 rounded-3xl flex items-center justify-center text-4xl lg:text-6xl">
                            <ion-icon name="location"></ion-icon>
                        </div>
                        <div>
                            <p class="text-slate-400 font-bold uppercase tracking-[0.3em] text-[10px] lg:text-xs mb-1">Localização Imediata</p>
                            <h2 class="text-3xl lg:text-5xl font-black uppercase tracking-tight text-emerald-400">
                                {{ $chamada->checkin->classe->nome }}
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-between items-center px-12 text-slate-500">
             <div class="flex items-center gap-3">
                <div class="w-7 h-7 bg-red-500 rounded-full animate-ping"></div>
                <span class="text-xs font-black uppercase tracking-[0.2em]">Chamada Urgente</span>
            </div>
            <p class="font-bold italic text-lg opacity-50 font-[Poppins]">Ministério Infantil</p>
        </div>
    </div>

</main>

<style>
    /* CSS para garantir que nada do layout base atrapalhe a visualização */
    nav, footer, .sidebar, header { display: none !important; }
    body { 
        background-color: #0f172a !important; 
        overflow: hidden !important; 
        margin: 0 !important; 
        padding: 0 !important; 
    }
</style>

@endsection