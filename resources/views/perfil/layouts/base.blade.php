<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_Yeled.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_Yeled.png') }}">
    <title>@yield('titulo')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-blue-50">
    
    @include('perfil.layouts._components.topo')
    
    <main class="pt-20 md:pt-32 px-4">
        @yield('conteudo')
    </main>
    
    @yield('scripts')
</body>
</html>