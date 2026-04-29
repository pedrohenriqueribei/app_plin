@php
    // Normalização das variáveis para diferentes modelos (Criança, Professor, Coordenador)
    $dataNascimento = $item->data_nasc ?? $item->dt_nasc;
    $dia = \Carbon\Carbon::parse($dataNascimento)->format('d');
    
    // Mapeamento de cores dinâmicas
    $colorClasses = [
        'rose' => ['bg' => 'bg-rose-500', 'text' => 'text-rose-500', 'light' => 'bg-rose-50', 'border' => 'border-rose-100', 'hover' => 'hover:shadow-rose-100'],
        'emerald' => ['bg' => 'bg-emerald-500', 'text' => 'text-emerald-500', 'light' => 'bg-emerald-50', 'border' => 'border-emerald-100', 'hover' => 'hover:shadow-emerald-100'],
        'blue' => ['bg' => 'bg-blue-500', 'text' => 'text-blue-500', 'light' => 'bg-blue-50', 'border' => 'border-blue-100', 'hover' => 'hover:shadow-blue-100'],
    ];

    $c = $colorClasses[$cor ?? 'rose'];
@endphp

<div class="group bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden hover:shadow-2xl {{ $c['hover'] }} transition-all duration-500">
    
    <div class="relative h-60 overflow-hidden">
        @if($item->foto)
            <img src="{{ asset('storage/'.$item->foto) }}" 
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                 alt="Foto de {{ $item->nome }}">
        @else
            <div class="w-full h-full bg-gradient-to-br from-gray-50 to-gray-100 flex flex-col items-center justify-center text-gray-300">
                <ion-icon name="person" class="text-6xl mb-2"></ion-icon>
                <span class="text-[10px] font-black uppercase tracking-widest opacity-50">Sem Foto</span>
            </div>
        @endif
        
        <div class="absolute top-4 right-4 bg-white/95 backdrop-blur-sm px-4 py-2 rounded-2xl shadow-lg text-center min-w-[65px] border border-white">
            <p class="text-[10px] font-black {{ $c['text'] }} uppercase leading-none mb-1 tracking-tighter">Dia</p>
            <p class="text-2xl font-black text-gray-900 leading-none">
                {{ $dia }}
            </p>
        </div>

        <div class="absolute bottom-4 left-4">
            <span class="px-3 py-1 {{ $c['bg'] }} text-white text-[9px] font-black uppercase tracking-widest rounded-lg shadow-lg">
                {{ $tipo }}
            </span>
        </div>
    </div>

    <div class="p-8">
        <div class="mb-4">
            <h3 class="text-2xl font-black text-gray-900 tracking-tight leading-tight group-hover:{{ $c['text'] }} transition-colors truncate">
                {{ $item->nome }}
            </h3>
            
            <div class="flex flex-wrap items-center gap-2 mt-3">
                <span class="px-3 py-1 bg-gray-50 text-gray-500 rounded-lg text-[9px] font-black uppercase tracking-widest border border-gray-100">
                    {{ $item->sexo_enum }}
                </span>

                @if(isset($item->idade))
                    <span class="px-3 py-1 {{ $c['light'] }} {{ $c['text'] }} rounded-lg text-[9px] font-black uppercase tracking-widest border {{ $c['border'] }}">
                        @if($tipo == 'crianca')
                            {{ $item->idade_label }}
                        @else
                            {{ $item->idade }} anos
                        @endif
                    </span>
                @endif

                @if($tipo == 'crianca')
                    <!-- local do check-in -->
                     <div class="flex items-center gap-3 text-slate-500">
                        <x-heroicon-s-qr-code class="w-4"/>
                        <span class="text-xxs font-medium">Último check-in:  <strong class="text-slate-700">{{ optional($crianca->ultimoCheckin)->created_at?->format('d/m/Y \à\s H:i') }}</strong></span>
                    </div>
                @endif

                @if(isset($item->funcao))
                    <span class="px-3 py-1 bg-gray-900 text-white rounded-lg text-[9px] font-black uppercase tracking-widest">
                        {{ $item->funcao }}
                    </span>
                @endif
            </div>
        </div>

        <div class="mt-6 pt-6 border-t border-gray-50 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full {{ $c['light'] }} flex items-center justify-center">
                    <x-heroicon-s-cake class="{{ $c['text'] }}"></x-heroicon-s-cake>
                </div>
                <div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest leading-none">Aniversário</p>
                    <p class="text-xs font-black text-gray-700 leading-tight">
                        {{ $item->dt_nascimento_formatado }}
                    </p>
                </div>
            </div>
            
            <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                <ion-icon name="heart" class="text-rose-400 text-xl"></ion-icon>
            </div>
        </div>
    </div>
</div>