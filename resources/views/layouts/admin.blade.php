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

    <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-slate-50">
    
        {{-- Overlay para fechar o menu ao clicar fora (Mobile) --}}
        <div x-show="sidebarOpen" 
            x-transition:opacity
            @click="sidebarOpen = false" 
            class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 lg:hidden">
        </div>

        {{-- Botão Mobile (Fica no Topo) --}}
        <div class="lg:hidden fixed top-4 left-4 z-50">
            <button @click="sidebarOpen = !sidebarOpen" 
                    class="p-3 bg-amber-400 text-violet-700 rounded-2xl shadow-lg flex items-center justify-center">
                <ion-icon x-show="!sidebarOpen" name="menu-outline" class="text-2xl"></ion-icon>
                <ion-icon x-show="sidebarOpen" name="close-outline" class="text-2xl"></ion-icon>
            </button>
        </div>

        <div class="pt-24 px-4 sm:px-6 lg:px-8 pb-12">
            <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-8">
                
                {{-- Sidebar Adaptável --}}
                @if(auth('user_admin')->check())
                <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                    class="fixed inset-y-0 left-0 z-50 w-72 transform transition-transform duration-300 ease-in-out 
                            lg:relative lg:translate-x-0 lg:z-0 flex-shrink-0">
                    
                    
                        <div class="sticky top-24 h-[calc(100vh-120px)] px-4 lg:px-0">
                            @component('admin._component._menu.barra_lateral') @endcomponent
                        </div>
                </aside>
                @endif

                {{-- Conteúdo Principal --}}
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