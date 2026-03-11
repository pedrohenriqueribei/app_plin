<!DOCTYPE html>
<html lang="pt-br" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeled - @yield('titulo')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    
    <link rel="icon" type="image/png" href="{{ asset('images/logo_Yeled.png') }}">
</head>
<body class="bg-slate-50 font-sans antialiased h-full">

    {{-- Menu Superior --}}
    @include('layouts._menus.topo') 

    {{-- Container Principal --}}
    <div class="pt-20 min-h-screen">
        @yield('conteudo')
    </div>

    @yield('script')
    
    <footer class="py-6 text-center text-slate-400 text-sm">
        &copy; {{ date('Year') }} Yeled - Gestão Administrativa
    </footer>
</body>
</html>