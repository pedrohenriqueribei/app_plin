@extends('perfil.layouts.base')

@section('titulo', 'Minha Turma')

@section('conteudo')
<main class="max-w-6xl mx-auto px-4 pb-12 mt-6">

    @component('msg_feedback_session') @endcomponent

    {{-- CABEÇALHO --}}
    <section class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden mb-8">
        <div class="bg-gradient-to-r from-blue-600 to-sky-600 px-8 py-8 text-white">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                <div>
                    <div class="flex flex-wrap gap-3 mb-4">
                        <span class="px-4 py-1 rounded-full bg-white/20 text-xs font-black uppercase tracking-widest">
                            {{ $escala->dt_escala_formatado }}
                        </span>
                        <span class="px-4 py-1 rounded-full bg-amber-400 text-amber-900 text-xs font-black uppercase tracking-widest">
                            {{ $escala->classe->nome }}
                        </span>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-black tracking-tight">
                        {{ $escala->culto->nome }}
                    </h1>

                    <p class="text-blue-100 mt-2 text-sm">
                        Gerencie presença e acompanhamento da turma
                    </p>
                </div>

                <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor ]) }}"
                   class="px-6 py-3 bg-white/15 backdrop-blur rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-white/25 transition">
                    Voltar
                </a>
            </div>
        </div>

        {{-- PROFESSORES --}}
        <div class="grid md:grid-cols-2 gap-6 p-8">
            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                <p class="text-xs uppercase font-black text-slate-400 mb-2">Professor Titular</p>
                <div class="flex items-center justify-between">
                    <p class="font-bold text-slate-700">{{ $escala->professor?->nome }}</p>
                    <span class="px-3 py-1 rounded-xl text-xs font-bold bg-{{ $escala->status->color() }}-100 text-{{ $escala->status->color() }}-700">
                        {{ $escala->status->label() }}
                    </span>
                </div>
                
            </div>

            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                <p class="text-xs uppercase font-black text-slate-400 mb-2">Apoio de Sala</p>

                @if($escala->apoio)
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-slate-700">{{ $escala->apoio->nome }}</p>
                        @if($escala->apoio && $escala->status_apoio)
                            <span class="px-3 py-1 rounded-xl text-xs font-bold 
                                bg-{{ $escala->status_apoio->color() }}-100 
                                text-{{ $escala->status_apoio->color() }}-700">
                                {{ $escala->status_apoio->label() }}
                            </span>
                        @endif
                    </div>
                @else
                    <form action="{{ route('perfil.professor.escala.definir.apoio', ['professor' => $professor, 'escala' => $escala]) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="w-full py-3 rounded-xl bg-amber-400 text-amber-900 font-black text-xs uppercase tracking-widest hover:bg-amber-300 transition">
                            Quero ser apoio
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </section>

    @if($escala->isFuture() && ($professor == $escala->professor || $professor == $escala->apoio))
    <section class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/60 border border-slate-100 p-6 mb-10">

        <div class="mb-6 text-center">
            <span class="inline-flex px-4 py-1 rounded-full bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-[0.2em]">
                Confirmação de Escala
            </span>

            <h3 class="mt-4 text-2xl font-black text-slate-800 tracking-tight">
                Você poderá participar?
            </h3>

            <p class="text-sm text-slate-500 mt-2">
                Confirme sua disponibilidade para esta escala.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            {{-- Confirmar presença --}}
            <form action="{{ route('perfil.professor.escala.confirmar', [$professor, $escala]) }}" method="POST">
                @csrf
                @method('PATCH')

                <button type="submit"
                    class="w-full group rounded-[1.5rem] border border-emerald-100 bg-emerald-50 hover:bg-emerald-100 p-5 text-left transition-all hover:scale-[1.02] shadow-sm hover:shadow-md">

                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <x-heroicon-o-check-circle class="w-8 h-8"/>
                        </div>

                        <div>
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500">
                                Eu vou
                            </p>
                            <h4 class="text-lg font-black text-slate-800 mt-1">
                                Confirmar Presença
                            </h4>
                            <p class="text-xs text-slate-500 mt-1">
                                Confirmar participação nesta escala
                            </p>
                        </div>
                    </div>
                </button>
            </form>

            {{-- Recusar presença --}}
            <form action="{{ route('perfil.professor.escala.naoconfirmar', [$professor, $escala]) }}" method="POST">
                @csrf
                @method('PATCH')

                <button type="submit"
                    class="w-full group rounded-[1.5rem] border border-orange-100 bg-orange-50 hover:bg-orange-100 p-5 text-left transition-all hover:scale-[1.02] shadow-sm hover:shadow-md">

                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-orange-100 text-orange-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <x-heroicon-o-x-circle class="w-8 h-8"/>
                        </div>

                        <div>
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-orange-500">
                                Não posso
                            </p>
                            <h4 class="text-lg font-black text-slate-800 mt-1">
                                Recusar Escala
                            </h4>
                            <p class="text-xs text-slate-500 mt-1">
                                Informar indisponibilidade nesta data
                            </p>
                        </div>
                    </div>
                </button>
            </form>
        </div>
    </section>
    @endif

    {{-- ESTATÍSTICAS --}}
    <section class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        @php
            $stats = [
                ['label' => 'Check-ins', 'val' => $checkinCriancas->count(), 'color' => 'blue'],
                ['label' => 'Presentes', 'val' => $totalPresentes, 'color' => 'emerald'],
                ['label' => 'Faltas', 'val' => $totalFaltas, 'color' => 'red'],
                ['label' => 'Alérgicos', 'val' => $totalComAlergia, 'color' => 'orange'],
                ['label' => 'Restrições', 'val' => $totalComRestricaoAlimentar, 'color' => 'indigo'],
            ];
        @endphp

        @foreach($stats as $item)
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 text-center">
                <p class="text-3xl font-black text-{{ $item['color'] }}-600">{{ $item['val'] }}</p>
                <p class="text-xs uppercase font-bold text-slate-400 mt-1">{{ $item['label'] }}</p>
            </div>
        @endforeach
    </section>

    {{-- CHECK-IN MANUAL --}}
    @if ($escala->culto->estaEmAndamento())
    <section class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-[2rem] p-6 mb-8 shadow-xl shadow-blue-200/50">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div class="text-white">
                <h3 class="text-xl font-black">Check-in Manual</h3>
                <p class="text-blue-100 text-sm">Adicione crianças manualmente à lista.</p>
            </div>

            <form action="{{ route('perfil.professor.escala.turma.checkin.manual', ['professor' => $professor, 'escala' => $escala]) }}"
                  method="POST"
                  class="flex gap-3 w-full md:w-auto">
                @csrf

                <input list="criancas-list"
                       id="crianca_input"
                       placeholder="Nome da criança..."
                       class="flex-1 md:w-72 h-12 rounded-2xl px-4 text-sm font-medium border-none">

                <datalist id="criancas-list">
                    @foreach($criancasDisponiveis as $crianca)
                        <option value="{{ $crianca->nome }} ({{ $crianca->idade_label }} )" data-id="{{ $crianca->id }}"></option>
                    @endforeach
                </datalist>

                <input type="hidden" name="crianca_id" id="crianca_id">

                <button type="submit"
                        class="px-6 h-12 bg-white text-blue-700 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-50 transition">
                    Incluir
                </button>
            </form>
        </div>
    </section>
    @endif

    {{-- LISTA --}}
    <section>
        <h2 class="text-xl font-black text-slate-700 mb-4">Lista de Chamada</h2>

        @if($checkinCriancas->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center border border-dashed border-slate-200">
                <p class="text-slate-400 font-semibold">Nenhum check-in realizado.</p>
            </div>
        @else
            <div class="grid md:grid-cols-2 gap-5">
                @foreach($checkinCriancas as $checkin)
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">

                        <div class="p-5 flex gap-4">
                            <div class="w-20 h-20 rounded-2xl overflow-hidden bg-slate-100">
                                @if($checkin->crianca->foto)
                                    <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" class="w-full h-full object-cover">
                                @endif
                            </div>

                            <div class="flex-1">
                                <a href="{{ route('perfil.professor.escala.turma.checkin.crianca', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}"
                                   class="font-bold text-slate-800 hover:text-blue-600">
                                    {{ $checkin->crianca->nome }}
                                </a>

                                <p class="text-sm text-slate-500 mt-1">
                                    {{ $checkin->mae->nome ?? $checkin->pai->nome ?? '-' }}
                                </p>

                                <div class="mt-3">
                                    @if($checkin->presenca_formatada == 'Presente')
                                        <span class="px-3 py-1 rounded-xl bg-emerald-100 text-emerald-700 text-xs font-bold">Presente</span>
                                    @elseif($checkin->presenca_formatada == 'Falta')
                                        <span class="px-3 py-1 rounded-xl bg-red-100 text-red-700 text-xs font-bold">Faltou</span>
                                    @else
                                        <span class="px-3 py-1 rounded-xl bg-slate-100 text-slate-500 text-xs font-bold">Aguardando</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($escala->estaNoHorarioDoCulto())
                        <div class="grid grid-cols-3 border-t border-slate-100">
                            <form action="{{ route('perfil.professor.escala.turma.chamada.presenca', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="w-full py-4 text-emerald-600 font-bold text-xs hover:bg-emerald-50">Presença</button>
                            </form>

                            <form action="{{ route('perfil.professor.escala.turma.chamada.falta', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="w-full py-4 text-red-600 font-bold text-xs hover:bg-red-50">Falta</button>
                            </form>

                            <a href="{{ route('perfil.professor.escala.turma.chamar.responsavel.create', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}"
                               class="flex items-center justify-center py-4 text-blue-600 font-bold text-xs hover:bg-blue-50">
                                Chamar
                            </a>
                        </div>
                        @endif

                    </div>
                @endforeach
            </div>
        @endif
    </section>

</main>
@endsection

@section('scripts')

<script>
document.getElementById('crianca_input').addEventListener('input', function() {
    const valor = this.value;
    const options = document.getElementById('criancas-list').options;
    let id = '';

    for (let i = 0; i < options.length; i++) {
        if (options[i].value === valor) {
            id = options[i].dataset.id;
            break;
        }
    }

    document.getElementById('crianca_id').value = id;
});
</script>

@endsection