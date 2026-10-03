@extends('perfil.layouts.base')

@section('titulo', 'Fazer Inscrição')

@section('conteudo')

<main class="max-w-4xl mx-auto mt-12 mb-20 px-4">
    
    @component('msg_feedback_session')
    @endcomponent

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                {{-- Banner --}}
                <div class="h-48 relative">
                    @if($evento->banner)
                        <img src="{{ asset('storage/' . $evento->banner) }}" alt="Banner" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-indigo-50 flex items-center justify-center text-indigo-200">
                            <ion-icon name="calendar" class="text-6xl"></ion-icon>
                        </div>
                    @endif
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-[9px] font-black text-indigo-600 uppercase tracking-widest shadow-sm">
                        {{ $evento->tipo_evento_enum }}
                    </div>
                </div>

                <div class="p-8">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">{{ $igreja->nome }}</p>
                    <h1 class="text-2xl font-black text-gray-900 leading-tight mb-4">{{ $evento->nome }}</h1>
                    
                    <p class="text-gray-500 text-sm leading-relaxed mb-8 italic">
                        "{{ Str::limit($evento->descricao, 150) }}"
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <ion-icon name="hourglass" class="text-orange-400 text-xl"></ion-icon>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Inscrições até</p>
                                <p class="text-xs font-bold text-gray-700">{{ $evento->dt_limite_inscricoes_formatado }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <ion-icon name="time" class="text-emerald-400 text-xl"></ion-icon>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Início do Evento</p>
                                <p class="text-xs font-bold text-gray-700">{{ $evento->dt_inicio_formatado }} às {{ $evento->hora_inicio_formatado }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <ion-icon name="time" class="text-rose-400 text-xl""></ion-icon>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Enceramento</p>
                                <p class="text-xs font-bold text-gray-700">{{ $evento->dt_fim_formatado }} às {{ $evento->hora_fim_formatado }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <ion-icon name="basketball" class="text-blue-500 text-xl"></ion-icon>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Idade</p>
                                <p class="text-xs font-bold text-gray-700">De {{ $evento->idade_min }} a {{ $evento->idade_max }} anos</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <ion-icon name="wallet" class="text-yellow-400 text-xl"></ion-icon>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Investimento</p>
                                <p class="text-xs font-bold text-gray-700">{{ $evento->taxa_inscricao_formatado }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Parcelamento</p>
                                <p class="text-xs font-bold text-gray-700">Até {{ $evento->parcelamento }}x</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-heroicon-s-map class="text-green-600 text-xl w-6 h-6"/>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Local</p>
                                <p class="text-xs font-bold text-gray-700">{{ $evento->local }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-3">
            <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100">
                <h2 class="text-xl font-black text-gray-900 mb-8 flex items-center gap-3">
                    <span class="w-1.5 h-6 bg-indigo-500 rounded-full"></span>
                    Finalizar Inscrição
                </h2>

                <form action="{{ route('perfil.mae.inscricao.store', ['mae' => $mae, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                      method="POST" 
                      enctype="multipart/form-data" 
                      class="space-y-8">
                    @csrf

                    <!-- SELECIONAR A CRIANÇA -->
                    <div class="space-y-2">
                        <label for="crianca_id" class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">Participante</label>
                        <div class="relative group">
                            <select name="crianca_id" id="crianca_id" 
                                    class="w-full bg-gray-50 border-2 @error('crianca_id') border-red-100 @else border-transparent @enderror group-hover:bg-white group-hover:border-indigo-100 focus:bg-white focus:border-indigo-500 rounded-2xl p-4 text-sm font-bold text-gray-700 transition-all outline-none appearance-none shadow-inner">
                                <option value="" disabled selected>Selecione o filho(a)...</option>
                                @foreach ($mae->filhos as $filho)
                                    <option value="{{ $filho->id }}" {{ old('crianca_id') == $filho->id ? 'selected' : '' }}>
                                        {{ $filho->nome }} ({{ $filho->idade }} anos)
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
                                <ion-icon name="chevron-down"></ion-icon>
                            </div>
                        </div>
                        @error('crianca_id') <p class="text-[10px] text-red-500 font-bold ml-2 uppercase tracking-wide">{{ $message }}</p> @enderror
                    </div>

                   <!-- SELECIONAR QUANTIDADE DE PARCELAMENTO -->

                    <div class="space-y-2">
                        <label for="parcelamento"
                            class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-2">
                            Parcelamento
                        </label>

                        <div class="relative group">

                            @if ((float) $evento->taxa_inscricao === 0.0)

                                {{-- Evento gratuito: parcelamento = 0 --}}
                                <select name="parcelamento" id="parcelamento"
                                    class="w-full bg-gray-100 border-2 border-transparent rounded-2xl p-4 text-sm font-bold text-gray-400 outline-none appearance-none shadow-inner cursor-not-allowed"
                                    disabled>
                                    <option value="0" selected>Sem parcelamento</option>
                                </select>

                                {{-- Como select disabled não é enviado pelo formulário --}}
                                <input type="hidden" name="parcelamento" value="0">

                            @else

                                {{-- Evento pago: usuário precisa escolher --}}
                                <select name="parcelamento" id="parcelamento"
                                    class="w-full bg-gray-50 border-2 @error('parcelamento') border-red-100 @else border-transparent @enderror 
                                        group-hover:bg-white group-hover:border-indigo-100 focus:bg-white focus:border-indigo-500 
                                        rounded-2xl p-4 text-sm font-bold text-gray-700 transition-all outline-none appearance-none shadow-inner">

                                    <option value="" disabled {{ old('parcelamento') === null ? 'selected' : '' }}>
                                        Selecione nº de parcelas
                                    </option>

                                    @for ($i = 1; $i <= $evento->parcelamento; $i++)
                                        <option value="{{ $i }}"
                                            {{ old('parcelamento') == $i ? 'selected' : '' }}>
                                            {{ $i }}x
                                            (de R$ {{ number_format($evento->taxa_inscricao / $i, 2, ',', '.') }} cada parcela)
                                        </option>
                                    @endfor

                                </select>

                            @endif

                            <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
                                <ion-icon name="chevron-down"></ion-icon>
                            </div>
                        </div>

                        @error('parcelamento')
                            <p class="text-[10px] text-red-500 font-bold ml-2 uppercase tracking-wide">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="pt-6">
                        <button type="submit" 
                                class="group w-full flex items-center justify-center gap-3 py-5 bg-gray-900 hover:bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-[0.3em] transition-all duration-300 shadow-2xl shadow-indigo-100 active:scale-[0.98]">
                            Confirmar Inscrição
                            <ion-icon name="checkmark-circle" class="text-xl text-emerald-400 group-hover:text-white transition-colors"></ion-icon>
                        </button>
                        
                        <p class="text-center text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-6">
                            Ao confirmar, sua solicitação passará por análise.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

@endsection