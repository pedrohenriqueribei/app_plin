@extends('perfil.layouts.base')

@section('titulo', 'Segurança: Alterar Senha')

@section('conteudo')

<div class="max-w-2xl mx-auto space-y-6 pb-12">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" class="flex items-center gap-2 text-sm font-bold text-slate-400 hover:text-yellow-500 transition-colors uppercase tracking-tight">
            <ion-icon name="arrow-back-outline" class="text-lg"></ion-icon>
            Voltar ao Perfil
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="px-8 py-8 bg-yellow-50/50 border-b border-yellow-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white text-yellow-500 rounded-2xl shadow-sm">
                    <ion-icon name="lock-open-outline" class="text-3xl"></ion-icon>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 font-[Poppins]">Atualizar Senha</h1>
                    <p class="text-slate-400 text-xs uppercase tracking-widest font-medium">Segurança da sua conta</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            @component('msg_feedback_session')
            @endcomponent

            <form action="{{ route('perfil.coordenador.update.password' , ['coordenador' => $coordenador]) }}" method="POST" class="space-y-6">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label for="password" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Nova Senha</label>
                        <input type="password" name="password" id="password" 
                            class="w-full rounded-2xl bg-gray-50 border-gray-200 text-slate-700 focus:ring-yellow-500 focus:border-yellow-500 py-3 px-4 transition-all"
                            placeholder="••••••••" autocomplete="new-password">
                        @error('password')
                            <p class="mt-2 text-xs text-red-500 font-medium italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1">
                        <label for="password_confirmation" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Confirmar Senha</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" 
                            class="w-full rounded-2xl bg-gray-50 border-gray-200 text-slate-700 focus:ring-yellow-500 focus:border-yellow-500 py-3 px-4 transition-all"
                            placeholder="••••••••" autocomplete="new-password">
                    </div>
                </div>

                <div class="bg-blue-50/30 rounded-2xl p-4 border border-blue-100/50">
                    <h4 class="text-[10px] font-black text-blue-500 uppercase tracking-widest mb-2 flex items-center gap-2">
                        <ion-icon name="shield-checkmark-outline"></ion-icon>
                        Dicas de Segurança
                    </h4>
                    <ul class="text-[11px] text-slate-500 space-y-1">
                        <li>• Mínimo de 8 caracteres para sua proteção.</li>
                        <li>• Recomendamos usar letras e números.</li>
                    </ul>
                </div>

                <div class="pt-6 flex flex-col md:flex-row gap-4">
                    <button type="submit" class="flex-1 px-8 py-4 rounded-2xl bg-yellow-500 text-white font-bold text-sm hover:bg-yellow-600 shadow-lg shadow-yellow-100 transition-all flex items-center justify-center gap-2 uppercase tracking-widest">
                        Confirmar Nova Senha
                    </button>
                    
                    <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" class="flex-1 px-8 py-4 rounded-2xl bg-slate-100 text-slate-500 font-bold text-sm hover:bg-slate-200 transition-all text-center uppercase tracking-widest">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <p class="text-center text-slate-300 text-[10px] uppercase tracking-[0.2em] font-medium">
        Seus dados estão protegidos por criptografia de ponta.
    </p>
</div>

@endsection