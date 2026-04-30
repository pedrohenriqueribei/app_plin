{{--
    Sidebar TailAdmin — Yeled Admin
    Uso:  @include('_components.menu')
    Requer: Alpine.js (já no layout) + Ionicons (já no layout)
--}}
@php
    $current = request()->route()?->getName() ?? '';
    $is = fn($pattern) => \Illuminate\Support\Str::is($pattern, $current) || request()->is(trim($pattern, '*.'));
    $linkBase = 'group flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-colors';
    $linkIdle = 'text-slate-300 hover:bg-slate-700/60 hover:text-white';
    $linkActive = 'bg-indigo-600/20 text-white border-l-2 border-indigo-400';

    $user_admin = null;
    if (auth('user_admin')->check()){
        $user_admin = auth()->user();
    }
@endphp

<aside
    x-data
    x-show="sidebarOpen || window.innerWidth >= 1024"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    class="fixed top-0 left-0 z-40 h-screen w-72 bg-slate-900 text-slate-100 flex flex-col shadow-xl lg:translate-x-0"
    style="display:none"
>
    {{-- Header --}}
    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-800">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/logo_Yeled.png') }}" class="h-20 mr-3" alt="Yeled Logo" />
            <div>
                <div class="font-bold text-white leading-tight">Yeled</div>
                <div class="text-[10px] uppercase tracking-widest text-slate-400">Admin</div>
            </div>
        </a>
        <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
            <ion-icon name="close-outline" class="text-2xl"></ion-icon>
        </button>
    </div>

    {{-- Nav --}}
    @if($user_admin != null)
    <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-6">
        <div>
            <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Menu</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                       class="{{ $linkBase }} {{ $is('admin.dashboard*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="grid-outline" class="text-lg"></ion-icon> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.crianca.index') }}"
                       class="{{ $linkBase }} {{ $is('admin/criancas*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="happy-outline" class="text-lg"></ion-icon> Crianças
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.classe-aluno.index') }}"
                       class="{{ $linkBase }} {{ $is('admin/classes*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="school-outline" class="text-lg"></ion-icon> Classes
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/check-ins') }}"
                       class="{{ $linkBase }} {{ $is('admin/check-ins*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="log-in-outline" class="text-lg"></ion-icon> Check-ins
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Ministério</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ url('/admin/eventos') }}"
                       class="{{ $linkBase }} {{ $is('admin/eventos*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="calendar-outline" class="text-lg"></ion-icon> Eventos
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/inscricoes') }}"
                       class="{{ $linkBase }} {{ $is('admin/inscricoes*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="reader-outline" class="text-lg"></ion-icon> Inscrições
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/escalas') }}"
                       class="{{ $linkBase }} {{ $is('admin/escalas*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="time-outline" class="text-lg"></ion-icon> Escalas
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.professor.index') }}"
                       class="{{ $linkBase }} {{ $is('admin/professores*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="people-outline" class="text-lg"></ion-icon> Professores
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coordenador.index') }}"
                       class="{{ $linkBase }} {{ $is('admin/coordenadores*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="ribbon-outline" class="text-lg"></ion-icon> Coordenadores
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Famílias</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.mae.index') }}"
                       class="{{ $linkBase }} {{ $is('admin/maes*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="woman-outline" class="text-lg"></ion-icon> Mães
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pai.index') }}"
                       class="{{ $linkBase }} {{ $is('admin/pais*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="man-outline" class="text-lg"></ion-icon> Pais
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.mensagens.index') }}"
                       class="{{ $linkBase }} {{ $is('admin/mensagens*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="mail-outline" class="text-lg"></ion-icon> Contatos
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Sistema</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.igreja.index') }}"
                       class="{{ $linkBase }} {{ $is('admin/igrejas*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="business-outline" class="text-lg"></ion-icon> Igrejas
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/usuarios') }}"
                       class="{{ $linkBase }} {{ $is('admin/usuarios*') ? $linkActive : $linkIdle }}">
                        <ion-icon name="person-circle-outline" class="text-lg"></ion-icon> Usuários
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    

    {{-- Footer / user --}}
    <div class="border-t border-slate-800 p-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.show', ['user_admin' => auth()->user()]) }}" class="inline-flex">
                <div class="w-9 h-9 rounded-full bg-indigo-500/30 flex items-center justify-center text-indigo-200 font-bold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->nome ?? 'Admin' }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email ?? '' }}</p>
                </div>
            </a>
            <form method="GET" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="text-slate-400 hover:text-white" title="Sair">
                    <ion-icon name="log-out-outline" class="text-xl"></ion-icon>
                </button>
            </form>
        </div>
    </div>
    @endif
</aside>

{{-- Backdrop mobile --}}
<div x-show="sidebarOpen"
     x-transition.opacity
     @click="sidebarOpen = false"
     class="fixed inset-0 z-30 bg-black/50 lg:hidden"
     style="display:none"></div>
