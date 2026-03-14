@extends('layouts.admin')

@section('conteudo')
<div class="max-w-6xl mx-auto space-y-6">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 ml-2">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Inbox de Suporte</h2>
            <p class="text-slate-500 font-medium">Gerencie as solicitações enviadas via Fale Conosco.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4">
        @forelse($mensagens as $msg)
            <div class="bg-white p-6 rounded-[2.5rem] border {{ $msg->lido ? 'border-slate-100 opacity-75' : 'border-violet-200 shadow-lg shadow-violet-50' }} transition-all flex flex-col md:flex-row items-start md:items-center gap-6">
                
                {{-- Status e Prioridade --}}
                <div class="flex md:flex-col items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center {{ $msg->prioridade == 'alta' ? 'bg-red-100 text-red-600' : 'bg-emerald-100 text-emerald-600' }}">
                        <ion-icon name="{{ $msg->prioridade == 'alta' ? 'alert-circle' : 'chatbubble-ellipses' }}" class="text-2xl"></ion-icon>
                    </div>
                    @if(!$msg->lido)
                        <span class="w-3 h-3 rounded-full bg-violet-500 animate-pulse" title="Nova mensagem"></span>
                    @endif
                </div>

                {{-- Conteúdo --}}
                <div class="flex-1 space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[10px] font-black uppercase tracking-widest px-2 py-0.5 rounded bg-slate-100 text-slate-500">{{ $msg->assunto }}</span>
                        <span class="text-xs font-bold text-slate-400 italic">{{ $msg->created_at->diffForHumans() }}</span>
                    </div>
                    <h4 class="text-lg font-black text-slate-800">{{ $msg->user->nome ?? 'Usuário Externo' }}</h4>
                    <p class="text-slate-600 text-sm leading-relaxed line-clamp-2">
                        {{ $msg->mensagem }}
                    </p>
                </div>

                {{-- Ações --}}
                <div class="flex items-center gap-2 w-full md:w-auto">
                    @if(!$msg->lido)
                        <form action="{{ route('admin.mensagens.ler', $msg) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="flex-1 md:flex-none bg-violet-600 hover:bg-violet-700 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all">
                                Marcar como lida
                            </button>
                        </form>
                    @endif
                    <button class="p-3 rounded-2xl bg-slate-100 text-slate-400 hover:bg-amber-400 hover:text-amber-900 transition-all">
                        <ion-icon name="eye-outline" class="text-xl"></ion-icon>
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center py-20 bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200">
                <ion-icon name="mail-open-outline" class="text-6xl text-slate-300 mb-4"></ion-icon>
                <p class="text-slate-500 font-bold tracking-tight">Nenhuma mensagem por aqui hoje!</p>
            </div>
        @endforelse

        {{-- Paginação --}}
        <div class="mt-4">
            {{ $mensagens->links() }}
        </div>
    </div>
</div>
@endsection