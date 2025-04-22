<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons.js"></script>
    <title>@yield('titulo')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-sky-50">
    @include('layouts._menus.topo')

    <div class="container mx-auto bg-slate-100 mt-1">
        <!--Conteúdo centralizado com largura máxima responsiva. -->
        
        @yield('conteudo')
    </div>
</body>
</html>