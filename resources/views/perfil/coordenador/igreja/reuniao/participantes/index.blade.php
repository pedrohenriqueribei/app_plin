@extends('perfil.layouts.base')

@section('titulo', 'Participantes da Reunião')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-20 px-4">
    
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 text-xs font-medium text-gray-400 uppercase tracking-widest">
                    <li>Reuniões</li>
                    <li><svg class="w-3 h-3 mx-1" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg></li>
                    <li class="text-sky-500">Participantes</li>
                </ol>
            </nav>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">{{ $reuniao->titulo }}</h1>
            <p class="text-gray-500 mt-1 flex items-center gap-2">
                <ion-icon name="location-outline"></ion-icon> {{ $reuniao->igreja->nome }} • <span class="font-bold text-sky-600">{{ $reuniao->tipo }}</span>
            </p>
        </div>

        <div class="flex gap-3 bg-white p-3 rounded-2xl shadow-sm border border-gray-100 text-sm">
            <div class="flex items-center gap-2 pr-4 border-r border-gray-100">
                <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                    <ion-icon name="calendar-outline"></ion-icon>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-bold leading-none">Data</p>
                    <p class="font-bold text-gray-700">{{ $reuniao->data_formatada }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <ion-icon name="time-outline"></ion-icon>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-bold leading-none">Horário</p>
                    <p class="font-bold text-gray-700">{{ $reuniao->horario_completo }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-sky-600 rounded-[2rem] shadow-xl shadow-sky-200 p-8 mb-10 relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-sky-500 rounded-full opacity-20"></div>
        <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-32 h-32 bg-sky-400 rounded-full opacity-10"></div>
        
        <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="text-white text-center lg:text-left">
                <h3 class="text-xl font-black uppercase tracking-tighter">Incluir Participante</h3>
                <p class="text-sky-100 text-sm opacity-90">Busque pelo nome para adicionar à lista oficial.</p>
            </div>

            <form method="POST" class="w-full max-w-xl flex flex-col md:flex-row gap-3" action="{{ route('perfil.coordenador.igreja.reuniao.participantes.add', ['coordenador' => $coordenador,'igreja' => $igreja, 'reuniao' => $reuniao]) }}">
                @csrf
                <div class="relative flex-1 group">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-sky-600 transition-colors">
                        <ion-icon name="search-outline"></ion-icon>
                    </span>
                    <input 
                        list="participantes-list"
                        id="participante_input"
                        placeholder="Digite o nome do participante..."
                        class="w-full h-14 pl-11 pr-4 rounded-2xl border-none focus:ring-4 focus:ring-white/20 shadow-inner text-gray-700 font-medium">
                </div>

                <datalist id="participantes-list">
                    @foreach($participantesDisponiveis as $p)
                        <option value="{{ $p['nome'] }} ({{ $p['label'] }})" data-id="{{ $p['id'] }}" data-type="{{ $p['type'] }}"></option>
                    @endforeach
                </datalist>

                <input type="hidden" name="participante_id" id="participante_id">
                <input type="hidden" name="participante_type" id="participante_type">

                <button type="submit" 
                    class="h-14 px-8 bg-white text-sky-600 font-black rounded-2xl hover:bg-sky-50 transition-all shadow-lg active:scale-95 flex items-center justify-center gap-2 text-xs uppercase tracking-widest">
                    <ion-icon name="person-add" class="text-lg"></ion-icon> Adicionar
                </button>
            </form>
        </div>
    </div>

    <form method="POST" class="w-full max-w-xl flex flex-col md:flex-row gap-3 mb-4" action="{{ route('perfil.coordenador.igreja.reuniao.professores.add', ['coordenador' => $coordenador,'igreja' => $igreja, 'reuniao' => $reuniao]) }}">
        @csrf
        @method('PATCH')
        <button type="submit" 
            class="h-14 px-8 text-white bg-sky-600 font-black rounded-2xl hover:bg-sky-800 transition-all shadow-lg active:scale-95 flex items-center justify-center gap-2 text-xs uppercase tracking-widest">
            <ion-icon name="person-add" class="text-lg"></ion-icon> Adicionar todos Professores
        </button>
    </form>

    <div class="bg-white rounded-[2rem] shadow-2xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex justify-between items-center">
            <h2 class="text-xl font-black text-gray-800 tracking-tight flex items-center gap-2">
                Confirmados e Pendentes
                <span class="px-2 py-1 bg-gray-100 text-gray-500 text-xs rounded-lg">{{ $reuniao->participantes->count() }}</span>
            </h2>
        </div>

        <div class="divide-y divide-gray-50">
            @forelse($reuniao->participantes as $participante)
                <div class="flex flex-col md:flex-row justify-between items-center p-6 hover:bg-gray-50/50 transition-all group">
                    <div class="flex items-center gap-4">
                        {{-- Lógica da Foto / Avatar --}}
                        <div class="relative shrink-0">
                            @if($participante->participante->foto)
                                <img src="{{ asset('storage/' . $participante->participante->foto) }}" 
                                    alt="{{ $participante->participante->nome }}"
                                    class="w-12 h-12 rounded-xl object-cover shadow-sm ring-2 ring-transparent group-hover:ring-sky-500 transition-all duration-300">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center text-gray-400 font-bold text-lg shadow-sm group-hover:from-sky-500 group-hover:to-sky-600 group-hover:text-white transition-all duration-300 uppercase">
                                    {{ substr($participante->participante->nome, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 group-hover:text-sky-600 transition-colors">{{ $participante->participante->nome }}</p>
                            <p class="text-xs text-gray-400 font-medium italic">Participante da Reunião</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-center mt-4 md:mt-0">
                        @include('perfil.coordenador.igreja.reuniao._componentes.reuniao-status-badge', ['status' => $participante->status])

                        @if($participante->status == 'pendente')
                        <form method="POST" action="{{ route('perfil.coordenador.igreja.reuniao.confirmar', [ 'coordenador' => $coordenador, 'igreja' => $igreja, 'reuniao' => $reuniao, 'participante' => $participante]) }}">
                            @csrf
                            @method('PATCH')
                            <button class="bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-sm active:scale-95 flex items-center gap-2">
                                <ion-icon name="checkmark-circle"></ion-icon> Confirmar
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-20 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300 text-4xl">
                        <ion-icon name="people-outline"></ion-icon>
                    </div>
                    <p class="text-gray-400 font-medium">Nenhum participante adicionado ainda.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mb-4 text-left">
        <a href="{{ route('perfil.coordenador.igreja.reuniao.show', [$coordenador, $igreja, $reuniao]) }}" class="inline-flex items-center text-sm text-slate-500 hover:text-orange-600 transition-colors">
            <ion-icon name="arrow-back-outline" class="mr-1"></ion-icon>
            Voltar
        </a>
    </div>
</main>

@endsection

@section('scripts')
    <script>
        document.getElementById('participante_input').addEventListener('input', function () {
            let input = this.value;
            let options = document.querySelectorAll('#participantes-list option');
            let idInput = document.getElementById('participante_id');
            let typeInput = document.getElementById('participante_type');

            idInput.value = '';
            typeInput.value = '';

            options.forEach(option => {
                if(option.value === input){
                    idInput.value = option.dataset.id;
                    typeInput.value = option.dataset.type;
                }
            });
        });
    </script>
@endsection