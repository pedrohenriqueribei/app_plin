<!DOCTYPE html>
<html lang="pt-br" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeled - @yield('titulo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
</head>
<body class="bg-slate-50 font-sans antialiased h-full">

    @include('layouts._menus.topo') 

    <div class="pt-24 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            <div class="flex flex-col lg:flex-row gap-8">
                
                {{-- Sidebar  --}}
                @if(auth('user_admin')->check())
                <aside class="w-full lg:w-72 flex-shrink-0">
                    <div class="sticky top-24 h-[calc(100vh-120px)]">
                        @component('admin._component._menu.barra_lateral') @endcomponent
                    </div>
                </aside>
                @endif
                
                {{-- Conteúdo Variável --}}
                <main class="flex-1 min-w-0">
                    @component('msg_feedback_session') @endcomponent
                    @yield('conteudo')
                </main>

            </div>
        </div>
    </div>

    @yield('script')
    
    <footer class="py-6 text-center text-slate-400 text-sm italic uppercase tracking-widest text-[10px]">
        &copy; {{ date('Y') }} Yeled - Gestão Administrativa de Departamento Infantil
    </footer>
</body>
</html>