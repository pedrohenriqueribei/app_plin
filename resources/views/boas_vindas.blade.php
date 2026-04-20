@extends('perfil.layouts.base')

@section('titulo', 'Cadastro realizado com sucesso')

@section('conteudo')
<main class="max-w-4xl mx-auto px-4 py-10">

    {{-- CARD PRINCIPAL --}}
    <section class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">

        {{-- TOPO --}}
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-10 text-center text-white">
            <div class="mx-auto w-20 h-20 rounded-full bg-white/20 backdrop-blur flex items-center justify-center mb-5">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h1 class="text-3xl md:text-4xl font-black tracking-tight">
                Cadastro realizado com sucesso!
            </h1>

            <p class="mt-3 text-blue-100 text-sm md:text-base max-w-2xl mx-auto">
                Seu acesso foi criado. Agora siga os próximos passos para concluir o cadastro e realizar o check-in das crianças com segurança e rapidez.
            </p>
        </div>

        {{-- PASSOS --}}
        <div class="p-8 md:p-10">

            <div class="space-y-6">

                {{-- PASSO 1 --}}
                <div class="relative overflow-hidden flex gap-4 items-start bg-slate-50 rounded-2xl p-5 border border-slate-100">
                    
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 text-blue-400 opacity-30 text-[90px] text-8xl">
                        <ion-icon name="at"></ion-icon>
                    </div>

                    <div class="relative z-10 w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center font-black text-lg shrink-0">
                        1
                    </div>

                    <div class="relative z-10">
                        <h3 class="text-lg font-black text-slate-800">Faça login no sistema</h3>
                        <p class="text-sm text-slate-500 mt-1 leading-relaxed">
                            Acesse a plataforma usando o <strong>e-mail e senha cadastrados</strong> para entrar em sua área exclusiva.
                        </p>
                    </div>
                </div>

                {{-- PASSO 2 --}}
                <div class="relative overflow-hidden flex gap-4 items-start bg-slate-50 rounded-2xl p-5 border border-slate-100">
    
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 flex gap-1 text-green-400 opacity-30 text-[42px] text-8xl">
                        <ion-icon name="car"></ion-icon>
                        <ion-icon name="boat"></ion-icon>
                        <ion-icon name="airplane"></ion-icon>
                        <ion-icon name="bicycle"></ion-icon>
                        <ion-icon name="football"></ion-icon>
                        <ion-icon name="woman"></ion-icon>
                    </div>

                    <div class="relative z-10 w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-black text-lg shrink-0">
                        2
                    </div>

                    <div class="relative z-10">
                        <h3 class="text-lg font-black text-slate-800">Cadastre seus filhos</h3>
                        <p class="text-sm text-slate-500 mt-1 leading-relaxed">
                            Após entrar no sistema, cadastre cada criança informando os dados necessários para participação nas atividades.
                        </p>
                    </div>
                </div>

                {{-- PASSO 3 --}}
                <div class="relative overflow-hidden flex gap-4 items-start bg-slate-50 rounded-2xl p-5 border border-slate-100">
    
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 opacity-30 text-[80px] text-8xl">
                        <x-heroicon-s-qr-code  class="w-24 h-24 text-yellow-400 group-hover:text-white" />
                    </div>

                    <div class="relative z-10 w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center font-black text-lg shrink-0">
                        3
                    </div>

                    <div class="relative z-10">
                        <h3 class="text-lg font-black text-slate-800">Leia o QR Code da igreja</h3>
                        <p class="text-sm text-slate-500 mt-1 leading-relaxed">
                            No dia do culto ou evento, utilize o <strong>QR Code disponibilizado pela igreja</strong> para realizar o check-in das crianças.
                        </p>
                    </div>
                </div>

            </div>

            {{-- BOTÃO --}}
            <div class="mt-10 text-center">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-blue-200 hover:scale-[1.02] transition-all">
                    Ir para o login
                </a>
            </div>

            {{-- RODAPÉ --}}
            <div class="mt-8 text-center">
                <p class="text-xs text-slate-400 font-medium">
                    Se precisar de ajuda, procure a equipe do Departamento Infantil da sua igreja.
                </p>
            </div>

        </div>
    </section>

</main>
@endsection