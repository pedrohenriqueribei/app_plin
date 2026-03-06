<nav class="fixed top-0 z-50 w-full bg-white border-b border-slate-200 shadow-sm">
    <div class="px-4 py-3 lg:px-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <img src="{{ asset('images/logo_Yeled.png') }}" class="h-8 mr-3" alt="Yeled Logo" />
                <span class="text-xl font-bold text-sky-700">Yeled</span>
            </div>
            
            <div class="flex items-center gap-4">
                <span class="hidden md:block text-sm text-slate-600">
                    <strong>{{ auth('user_admin')->user()->primeiro_nome.' '.auth('user_admin')->user()->ultimo_nome ?? ' ' }}</strong>
                </span>
                <form action="{{ route('admin.logout') }}" method="GET">
                    @csrf
                    <button type="submit" class="text-slate-500 hover:text-red-600 transition">
                        <ion-icon name="log-out-outline" class="text-2xl"></ion-icon>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>