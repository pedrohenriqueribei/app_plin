<aside id="sidebar" class="w-full md:w-64 bg-white md:min-h-screen">
    <div class="px-4 py-6">
        <ul class="space-y-1 font-medium">
            
            {{-- Início: Dashboard --}}
            <li>
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center p-3 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <ion-icon name="grid-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm">Dashboard</span>
                </a>
            </li>

            {{-- GRUPO 1: GESTÃO DE PESSOAS --}}
            <li class="pt-4 pb-2">
                <span class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Gestão de Pessoas</span>
            </li>

            <li>
                <a href="{{ route('admin.crianca.index') }}" class="flex items-center p-3 rounded-lg transition-colors {{ request()->routeIs('admin.crianca.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <ion-icon name="happy-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm">Crianças</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.mae.index') }}" class="flex items-center p-3 rounded-lg transition-colors {{ request()->routeIs('admin.mae.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <ion-icon name="woman-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm">Mães</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.pai.index') }}" class="flex items-center p-3 rounded-lg transition-colors {{ request()->routeIs('admin.pai.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <ion-icon name="man-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm">Pais</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.professor.index') }}" class="flex items-center p-3 rounded-lg transition-colors {{ request()->routeIs('admin.professor.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <ion-icon name="school-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm">Professores</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.coordenador.index') }}" class="flex items-center p-3 rounded-lg transition-colors {{ request()->routeIs('admin.coordenador.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <ion-icon name="briefcase-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm">Coordenadores</span>
                </a>
            </li>

            {{-- GRUPO 2: INSTITUCIONAL --}}
            <li class="pt-4 pb-2">
                <span class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Institucional</span>
            </li>

            <li>
                <a href="{{ route('admin.igreja.index') }}" class="flex items-center p-3 rounded-lg transition-colors {{ request()->routeIs('admin.igreja.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <ion-icon name="business-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm">Igrejas</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.pastor.index') }}" class="flex items-center p-3 rounded-lg transition-colors {{ request()->routeIs('admin.pastor.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <ion-icon name="people-circle-outline" class="text-xl"></ion-icon>
                    <span class="ml-3 text-sm">Pastores</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.vincular-filhos.index') }}" 
                   class="flex items-center justify-between p-3 rounded-lg group transition-colors 
                   {{ request()->routeIs('admin.vincular-filhos.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <div class="flex items-center">
                        <ion-icon name="people-outline" class="text-xl"></ion-icon>
                        <span class="ml-3 text-sm">Vincular Filhos</span>
                    </div>
                    <ion-icon name="chevron-forward-outline" class="text-xs opacity-0 group-hover:opacity-100 transition-opacity"></ion-icon>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.classe-aluno.index') }}" 
                   class="flex items-center justify-between p-3 rounded-lg group transition-colors 
                   {{ request()->routeIs('admin.classe-aluno.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <div class="flex items-center">
                        <ion-icon name="school-outline" class="text-xl"></ion-icon>
                        <span class="ml-3 text-sm">Classe de Alunos</span>
                    </div>
                    <ion-icon name="chevron-forward-outline" class="text-xs opacity-0 group-hover:opacity-100 transition-opacity"></ion-icon>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.contratos.index') }}" 
                   class="flex items-center justify-between p-3 rounded-lg group transition-colors 
                   {{ request()->routeIs('admin.contratos.*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <div class="flex items-center">
                        <ion-icon name="document-text-outline" class="text-xl"></ion-icon>
                        <span class="ml-3 text-sm">Contratos</span>
                    </div>
                    <ion-icon name="chevron-forward-outline" class="text-xs opacity-0 group-hover:opacity-100 transition-opacity"></ion-icon>
                </a>
            </li>

            <li class="pt-4 pb-2">
                <span class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Configurações</span>
            </li>

            <li>
                <a href="{{ route('admin.show', auth('user_admin')->id()) }}" 
                   class="flex items-center justify-between p-3 rounded-lg group transition-colors 
                   {{ request()->routeIs('admin.show') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-sky-600' }}">
                    <div class="flex items-center">
                        <ion-icon name="person-circle-outline" class="text-xl"></ion-icon>
                        <span class="ml-3 text-sm">Meu Perfil</span>
                    </div>
                </a>
            </li>
        </ul>
    </div>
</aside>