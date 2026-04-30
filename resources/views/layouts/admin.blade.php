<!DOCTYPE html>
<html lang="pt-BR" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Yeled Admin')</title>

    {{-- Tailwind compilado pelo Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Alpine.js + Ionicons (CDN) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    {{-- Aplica dark mode antes do paint para evitar flash --}}
    <script>
        (function () {
            try {
                if (localStorage.getItem('yeled-dark') === '1') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    @stack('head')
</head>
<body class="font-sans antialiased bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200"
      x-data="{ sidebarOpen: false, dark: localStorage.getItem('yeled-dark') === '1' }"
      x-init="$watch('dark', v => {
                  localStorage.setItem('yeled-dark', v ? '1' : '0');
                  document.documentElement.classList.toggle('dark', v);
                  window.dispatchEvent(new CustomEvent('yeled:theme-change', { detail: { dark: v } }));
              })">

    @include('_components.menu')

    {{-- Conteúdo principal (deslocado pela sidebar em desktop) --}}
    <div class="lg:ml-72 min-h-screen flex flex-col">
        {{-- Topbar --}}
        <header class="sticky top-0 z-20 bg-white/80 dark:bg-slate-800/80 backdrop-blur border-b border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between px-6 py-3">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-600 dark:text-slate-300">
                        <ion-icon name="menu-outline" class="text-2xl"></ion-icon>
                    </button>
                    <div>
                        <h1 class="text-lg font-bold text-slate-800 dark:text-white leading-tight">
                            @yield('page-title', 'Painel')
                        </h1>
                        <p class="text-xs text-slate-500 dark:text-slate-400">@yield('page-subtitle', '')</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button @click="dark = !dark"
                            class="flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-600 transition">
                        <ion-icon x-show="!dark" name="moon-outline" class="text-lg"></ion-icon>
                        <ion-icon x-show="dark" name="sunny-outline" class="text-lg"></ion-icon>
                    </button>
                </div>
            </div>
        </header>

        {{-- Flash messages --}}
        @if(session('success') || session('error'))
            <div class="px-6 pt-4">
                @if(session('success'))
                    <div class="rounded-xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 px-4 py-3 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="rounded-xl bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 px-4 py-3 text-sm">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        @endif

        <main class="flex-1 p-6">
            @yield('conteudo')
        </main>

        <footer class="px-6 py-4 text-xs text-slate-500 dark:text-slate-500 border-t border-slate-200 dark:border-slate-700">
            © {{ date('Y') }} Yeled — Gestão do departamento infantil.
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
