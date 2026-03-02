@extends('layouts.simples')

@section('titulo', 'Perfil do Administrador')

@section('conteudo')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="flex flex-col lg:flex-row gap-6">
        
        {{-- Barra Lateral (Menu Admin) --}}
        <aside class="w-full lg:w-64">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
                @component('admin._component._menu.barra_lateral') @endcomponent
            </div>
        </aside>

        {{-- Área de Conteúdo --}}
        <main class="flex-1">
            @component('msg_feedback_session') @endcomponent

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                {{-- Header do Perfil --}}
                <div class="h-32 bg-gradient-to-r from-sky-600 to-indigo-600"></div>
                
                <div class="px-8 pb-8">
                    <div class="relative flex justify-between items-end -mt-12 mb-6">
                        <div class="p-1 bg-white rounded-2xl shadow-lg">
                            @if($user_admin->foto)
                                <img src="{{ asset('storage/' . $user_admin->foto) }}" class="w-32 h-32 rounded-xl object-cover">
                            @else
                                <div class="w-32 h-32 rounded-xl bg-slate-200 flex items-center justify-center text-slate-400">
                                    <ion-icon name="person" size="large"></ion-icon>
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex gap-2">
                            <a href="{{ route('admin.edit', $user_admin) }}" class="flex items-center gap-2 px-4 py-2 bg-sky-50 text-sky-700 font-semibold rounded-lg hover:bg-sky-100 transition">
                                <ion-icon name="create-outline"></ion-icon> Editar Perfil
                            </a>
                        </div>
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">{{ $user_admin->nome }}</h1>
                        <p class="text-slate-500">{{ $user_admin->funcao_enum }}</p>
                    </div>

                    <hr class="my-6 border-slate-100">

                    {{-- Grid de Informações --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
                        <div class="space-y-1">
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">CPF</p>
                            <p class="text-slate-700 font-medium">{{ $user_admin->cpf }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">E-mail</p>
                            <p class="text-slate-700 font-medium">{{ $user_admin->email }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Telefone</p>
                            <p class="text-slate-700 font-medium">{{ $user_admin->telefone }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Nascimento</p>
                            <p class="text-slate-700 font-medium">{{ $user_admin->dt_nascimento_formatado }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Ativação</p>
                            <p class="text-slate-700 font-medium">{{ $user_admin->dt_ativacao_formatado }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Estado Civil</p>
                            <p class="text-slate-700 font-medium">{{ $user_admin->estado_civil_enum }}</p>
                        </div>
                    </div>

                    {{-- Ações Destrutivas --}}
                    <div class="mt-12 pt-6 border-t border-slate-100 flex justify-end">
                        <form action="{{ route('admin.destroy', $user_admin) }}" method="POST" onsubmit="return confirm('Excluir permanentemente?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm font-semibold text-red-400 hover:text-red-600 transition">
                                Excluir minha conta
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection