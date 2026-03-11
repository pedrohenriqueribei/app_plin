<div class="bg-amber-400 p-1.5 rounded-[2.5rem] h-[calc(100vh-120px)] shadow-inner overflow-hidden">
    
    <div class="bg-violet-500 rounded-[2rem] h-full py-6 px-3 flex flex-col overflow-y-auto scrollbar-thin scrollbar-thumb-white/20">

        <ul class="space-y-1 font-medium">
            
            {{-- Dashboard --}}
            <li>
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center p-3 rounded-xl transition-all duration-200 
                   {{ request()->routeIs('admin.dashboard') ? 'bg-white text-violet-600 shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <ion-icon name="grid-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm font-bold uppercase tracking-wider">Dashboard</span>
                </a>
            </li>

            {{-- GRUPO 1: GESTÃO DE PESSOAS --}}
            <li class="pt-6 pb-2">
                <span class="px-4 text-[10px] font-black text-emerald-300 uppercase tracking-[0.2em]">Gestão de Pessoas</span>
            </li>

            @php
                $pessoas = [
                    ['route' => 'admin.crianca.index', 'icon' => 'happy-outline', 'label' => 'Crianças'],
                    ['route' => 'admin.mae.index', 'icon' => 'woman-outline', 'label' => 'Mães'],
                    ['route' => 'admin.pai.index', 'icon' => 'man-outline', 'label' => 'Pais'],
                    ['route' => 'admin.professor.index', 'icon' => 'school-outline', 'label' => 'Professores'],
                    ['route' => 'admin.coordenador.index', 'icon' => 'briefcase-outline', 'label' => 'Coordenadores'],
                ];
            @endphp

            @foreach($pessoas as $item)
            <li>
                <a href="{{ route($item['route']) }}" 
                   class="flex items-center p-3 rounded-xl transition-all duration-200 
                   {{ request()->routeIs($item['route'].'*') ? 'bg-white text-violet-600 shadow-lg' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <ion-icon name="{{ $item['icon'] }}" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm font-bold">{{ $item['label'] }}</span>
                </a>
            </li>
            @endforeach

            {{-- GRUPO 2: INSTITUCIONAL --}}
            <li class="pt-6 pb-2 border-t border-white/10 mt-4">
                <span class="px-4 text-[10px] font-black text-emerald-300 uppercase tracking-[0.2em]">Institucional</span>
            </li>

            <li>
                <a href="{{ route('admin.igreja.index') }}" class="flex items-center p-3 rounded-xl transition-all {{ request()->routeIs('admin.igreja.*') ? 'bg-white text-violet-600 shadow-lg' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <ion-icon name="business-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm font-bold">Igrejas</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.pastor.index') }}" class="flex items-center p-3 rounded-xl transition-all {{ request()->routeIs('admin.pastor.*') ? 'bg-white text-violet-600 shadow-lg' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <ion-icon name="people-circle-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm font-bold">Pastores</span>
                </a>
            </li>

            {{-- LINKS ESPECIAIS (Com Chevron) --}}
            @php
                $especiais = [
                    ['route' => 'admin.vincular-filhos.index', 'icon' => 'people-outline', 'label' => 'Vincular Filhos'],
                    ['route' => 'admin.classe-aluno.index', 'icon' => 'school-outline', 'label' => 'Classe de Alunos'],
                    ['route' => 'admin.contratos.index', 'icon' => 'document-text-outline', 'label' => 'Contratos'],
                ];
            @endphp

            @foreach($especiais as $item)
            <li>
                <a href="{{ route($item['route']) }}" 
                   class="flex items-center justify-between p-3 rounded-xl group transition-all 
                   {{ request()->routeIs($item['route'].'*') ? 'bg-white text-violet-600 shadow-lg' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center">
                        <ion-icon name="{{ $item['icon'] }}" class="text-xl"></ion-icon>
                        <span class="ml-3 text-sm font-bold">{{ $item['label'] }}</span>
                    </div>
                    <ion-icon name="chevron-forward-outline" class="text-xs opacity-0 group-hover:opacity-100 transition-opacity"></ion-icon>
                </a>
            </li>
            @endforeach

            <li class="pt-6 pb-2 border-t border-white/10 mt-4">
                <span class="px-4 text-[10px] font-black text-emerald-300 uppercase tracking-[0.2em]">Configurações</span>
            </li>

            <li>
                <a href="{{ route('admin.show', auth('user_admin')->id()) }}" 
                   class="flex items-center p-3 rounded-xl transition-all {{ request()->routeIs('admin.show') ? 'bg-white text-violet-600 shadow-lg' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <ion-icon name="person-circle-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm font-bold">Meu Perfil</span>
                </a>
            </li>
        </ul>
    </div>
</div>