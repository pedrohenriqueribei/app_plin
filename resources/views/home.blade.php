@extends('perfil.layouts.base')

@section('titulo', 'Início')

@section('conteudo')

<div class="max-w-5xl mx-auto pb-12 space-y-8">
    
    <div class="bg-gradient-to-r from-slate-800 to-slate-700 rounded-[2.5rem] p-8 text-white shadow-lg relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-3xl font-bold font-[Poppins] mb-2">Olá, {{ Auth::user()->name ?? 'Bem-vindo(a)' }}! 👋</h1>
            <p class="text-slate-300 text-sm max-w-md">
                Que bom ter você aqui. Este é o seu painel de gestão familiar para as atividades da nossa igreja.
            </p>
        </div>
        <ion-icon name="heart" class="absolute -right-10 -bottom-10 text-[15rem] text-white/5"></ion-icon>
    </div>

    @component('msg_feedback_session')
    @endcomponent

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <a href="{{ route('perfil.mae.login') }}" class="group bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-rose-100 hover:-translate-y-1 transition-all duration-300">
            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-rose-50 text-rose-500 rounded-3xl flex items-center justify-center text-4xl mb-6 group-hover:bg-rose-500 group-hover:text-white transition-colors duration-300">
                    <ion-icon name="woman-outline"></ion-icon>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Sou Mãe</h3>
                <p class="text-sm text-slate-400 mt-2">Gestão dos filhos e dados familiares.</p>
            </div>
        </a>

        <a href="{{ route('perfil.pai.login') }}" class="group bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-blue-100 hover:-translate-y-1 transition-all duration-300">
            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-blue-50 text-blue-500 rounded-3xl flex items-center justify-center text-4xl mb-6 group-hover:bg-blue-500 group-hover:text-white transition-colors duration-300">
                    <ion-icon name="man-outline"></ion-icon>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Sou Pai</h3>
                <p class="text-sm text-slate-400 mt-2">Acesso rápido ao perfil e check-in.</p>
            </div>
        </a>

        <a href="{{ route('perfil.professor.login') }}" class="group bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-emerald-100 hover:-translate-y-1 transition-all duration-300">
            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-emerald-50 text-emerald-500 rounded-3xl flex items-center justify-center text-4xl mb-6 group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-300">
                    <ion-icon name="school-outline"></ion-icon>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Professor</h3>
                <p class="text-sm text-slate-400 mt-2">Lançar chamadas e atividades de aula.</p>
            </div>
        </a>

        <a href="{{ route('perfil.coordenador.login') }}" class="group bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-amber-100 hover:-translate-y-1 transition-all duration-300">
            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-amber-50 text-amber-500 rounded-3xl flex items-center justify-center text-4xl mb-6 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                    <ion-icon name="briefcase-outline"></ion-icon>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Coordenador</h3>
                <p class="text-sm text-slate-400 mt-2">Gestão de turmas e voluntários.</p>
            </div>
        </a>

        <a href="{{ route('admin.login') }}" class="group bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-slate-200 hover:-translate-y-1 transition-all duration-300 md:col-span-2 lg:col-span-1">
            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-slate-100 text-slate-600 rounded-3xl flex items-center justify-center text-4xl mb-6 group-hover:bg-slate-800 group-hover:text-white transition-colors duration-300">
                    <ion-icon name="settings-outline"></ion-icon>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Administrador</h3>
                <p class="text-sm text-slate-400 mt-2">Configurações globais do sistema.</p>
            </div>
        </a>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- <a href="{{ route('perfil.crianca.index') }}" class="group bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md hover:border-blue-100 transition-all"> --}}
            <div class="flex flex-col items-center text-center space-y-4">
                <div class="p-4 bg-blue-50 text-blue-500 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                    <ion-icon name="people-outline" class="text-4xl"></ion-icon>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 tracking-tight">Gerenciar Crianças</h3>
                    <p class="text-xs text-slate-400 mt-1">Cadastre ou atualize os dados dos seus filhos.</p>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-blue-500 flex items-center gap-1">
                    Acessar <ion-icon name="chevron-forward-outline"></ion-icon>
                </span>
            </div>
        {{-- </a> --}}

        @php
            // Lógica simples para decidir se redireciona para pai ou mãe
            
            $rotaPerfil = '#'; // Rota padrão ou de erro

            if (Auth::guard('pai')->check()) {
                $rotaPerfil = route('perfil.pai.show', ['pai' => Auth::guard('pai')->id()]);
            } elseif (Auth::guard('mae')->check()) {
                $rotaPerfil = route('perfil.mae.show', ['mae' => Auth::guard('mae')->id()]);
            } elseif (Auth::guard('professor')->check()) {
                $rotaPerfil = route('perfil.professor.show', ['professor' => Auth::guard('professor')->id()]);
            } elseif (Auth::guard('coordenador')->check()) {
                $rotaPerfil = route('perfil.coordenador.show', ['coordenador' => Auth::guard('coordenador')->id()]);
            }

        @endphp
        <a href="{{ $rotaPerfil }}" class="group bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md hover:border-rose-100 transition-all">
            <div class="flex flex-col items-center text-center space-y-4">
                <div class="p-4 bg-rose-50 text-rose-500 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                    <ion-icon name="person-circle-outline" class="text-4xl"></ion-icon>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 tracking-tight">Meus Dados</h3>
                    <p class="text-xs text-slate-400 mt-1">Mantenha seu contato e endereço atualizados.</p>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-rose-500 flex items-center gap-1">
                    Ver Perfil <ion-icon name="chevron-forward-outline"></ion-icon>
                </span>
            </div>
        </a>

        <a href="{{ $rotaPerfil }}" class="group bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md hover:border-amber-100 transition-all">
            <div class="flex flex-col items-center text-center space-y-4">
                <div class="p-4 bg-amber-50 text-amber-500 rounded-2xl group-hover:scale-110 transition-transform duration-300">
                    <ion-icon name="shield-checkmark-outline" class="text-4xl"></ion-icon>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 tracking-tight">Segurança</h3>
                    <p class="text-xs text-slate-400 mt-1">Alterar senha e configurações de acesso.</p>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-amber-600 flex items-center gap-1">
                    Configurar <ion-icon name="chevron-forward-outline"></ion-icon>
                </span>
            </div>
        </a>

    </div>

    <div class="bg-emerald-50 border border-emerald-100 rounded-[2rem] p-6 flex flex-col md:flex-row items-center gap-6">
        <div class="bg-white p-4 rounded-2xl shadow-sm text-emerald-500 text-3xl">
            <ion-icon name="calendar-outline"></ion-icon>
        </div>
        <div class="flex-1 text-center md:text-left">
            <h4 class="font-bold text-emerald-900">Check-in disponível!</h4>
            <p class="text-sm text-emerald-700/80">Lembre-se de manter os dados de saúde das crianças atualizados para um check-in mais rápido no próximo culto.</p>
        </div>
        <button class="bg-emerald-500 text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-emerald-600 transition-all">
            Ver Eventos
        </button>
    </div>

    <div class="text-center">
        <p class="text-slate-400 text-xs italic">Precisa de ajuda com o cadastro? <a href="{{ route('fale_conosco') }}" class="text-blue-500 font-bold underline">Fale com o ministério infantil</a></p>
    </div>

    <div class="pt-12 text-center border-t border-gray-100">
        <p class="text-slate-400 text-xs uppercase tracking-[0.3em] font-black">
            Sistema Integrado de Gestão Infantil
        </p>
    </div>

</div>

@endsection