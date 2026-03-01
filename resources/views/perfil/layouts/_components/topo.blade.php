<nav class="p-0 bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-sm md:flex md:items-center md:justify-between fixed top-0 w-full z-[100] transition-all duration-300">

    <div class="flex justify-between items-center">
        <a href="/" class="flex items-center gap-3 group">
            <img class="h-14 md:h-24 w-auto transition-transform group-hover:scale-105" src="{{ asset('images/logo_Yeled.png') }}" alt="Logo Yeled">
            <span class="text-xl md:text-2xl font-bold font-[Poppins] text-blue-800 tracking-tight leading-none">
                Yeled <span class="text-blue-500 font-light block md:inline text-xs md:text-xl uppercase md:normal-case">Plataforma Infantil</span>
            </span>
        </a>

        <span class="text-3xl cursor-pointer md:hidden block text-blue-800">
            <ion-icon name="menu" onclick="Menu(this)"></ion-icon>
        </span>
    </div>

    <ul class="md:flex md:items-center md:gap-2 z-[-1] md:z-auto md:static absolute bg-white/95 md:bg-transparent w-full left-0 md:w-auto md:py-0 py-6 md:pl-0 pl-7 md:opacity-100 opacity-0 top-[-400px] transition-all ease-in duration-500 border-b md:border-none border-gray-100">

        @guest
            <li class="my-4 md:my-0">
                <a href="{{ route('tipoLogin') }}" class="inline-block text-center w-[90%] md:w-auto bg-transparent border-2 border-blue-600 text-blue-600 font-semibold px-6 py-2 rounded-lg hover:bg-blue-600 hover:text-white duration-300">
                    Login
                </a>
            </li>
            <li class="my-4 md:my-0">
                <a href="{{ route('registrar') }}" class="inline-block text-center w-[90%] md:w-auto bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg hover:bg-blue-700 shadow-md shadow-blue-200 duration-300">
                    Registrar
                </a>
            </li>
        @endguest

        {{-- Loop simplificado para os tipos de usuários Logados --}}
        @php
            $guards = ['mae', 'pai', 'coordenador', 'professor'];
        @endphp

        @foreach($guards as $guard)
            @auth($guard)
                <li class="flex flex-col md:flex-row items-start md:items-center gap-4 bg-gray-50 md:bg-blue-50/50 p-3 md:p-1 md:pr-4 rounded-xl">
                    <a href="{{ route('perfil.'.$guard.'.show', [$guard => auth()->guard($guard)->user()->id]) }}">
                    <div class="flex items-center gap-3">
                        @if(auth()->guard($guard)->user()->foto)
                                <div class="w-10 h-10 overflow-hidden rounded-full ring-2 ring-white shadow-sm hover:scale-105 transition-transform">
                                    <img src="{{ asset('storage/' . auth()->guard($guard)->user()->foto) }}" alt="Foto" class="w-full h-full object-cover">
                                </div>
                            
                        @else
                            <div class="w-10 h-10 bg-blue-200 rounded-full flex items-center justify-center text-blue-600 font-bold">
                                {{ substr(auth()->guard($guard)->user()->nome, 0, 1) }}
                            </div>
                        @endif
                        
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-gray-800">{{ auth()->guard($guard)->user()->nome }}</span>
                            <span class="text-[10px] uppercase text-blue-500 font-bold tracking-tighter">{{ $guard }}</span>
                        </div>
                    </div>
                    </a>

                    <a href="{{ route('perfil.'.$guard.'.logout') }}" 
                       class="text-xs font-bold text-red-500 hover:text-red-700 bg-red-50 px-3 py-1 rounded-md transition-colors">
                        Sair
                    </a>
                </li>
            @endauth
        @endforeach
    </ul>
</nav>

<div class="h-16 md:h-2"></div>

<script>
    function Menu(e) {
        let list = document.querySelector('ul');
        if (e.name === 'menu') {
            e.name = 'close';
            list.classList.add('top-[72px]');
            list.classList.add('opacity-100');
        } else {
            e.name = 'menu';
            list.classList.remove('top-[72px]');
            list.classList.remove('opacity-100');
        }
    }
</script>