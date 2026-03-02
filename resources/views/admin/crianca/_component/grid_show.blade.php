<div class="space-y-8">
    {{-- Bloco 1: Informações de Saúde e Alertas (Prioridade Visual) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-4 rounded-xl {{ $crianca->pne ? 'bg-orange-50 border border-orange-100' : 'bg-slate-50' }}">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Saúde/PNE</span>
            <p class="mt-1 text-slate-700 font-medium italic">
                {!! $crianca->pne ? '<span class="text-orange-600">Possui Necessidades Especiais</span>' : 'Sem necessidades especiais' !!}
            </p>
        </div>

        <div class="p-4 rounded-xl {{ $crianca->alergias ? 'bg-red-50 border border-red-100' : 'bg-slate-50' }}">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Alergias</span>
            <p class="mt-1 font-medium {{ $crianca->alergias ? 'text-red-600' : 'text-slate-700' }}">
                {{ $crianca->alergias ?: 'Nenhuma registrada' }}
            </p>
        </div>

        <div class="p-4 rounded-xl bg-slate-50">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Restrição Alimentar</span>
            <p class="mt-1 text-slate-700 font-medium">{{ $crianca->restricao_alimentar ?: 'Nenhuma' }}</p>
        </div>
    </div>

    {{-- Bloco 2: Dados Cadastrais --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 px-2">
        <div>
            <span class="block text-xs font-bold text-slate-400 uppercase">Data de Nascimento</span>
            <span class="text-slate-700">{{ $crianca->dt_nascimento_formatado }}</span>
        </div>
        <div>
            <span class="block text-xs font-bold text-slate-400 uppercase">Sexo</span>
            <span class="text-slate-700">{{ $crianca->sexo_enum }}</span>
        </div>
        <div>
            <span class="block text-xs font-bold text-slate-400 uppercase">Status</span>
            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold {{ $crianca->membro ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                {{ $crianca->membro ? 'MEMBRO' : 'VISITANTE' }}
            </span>
        </div>
        <div>
            <span class="block text-xs font-bold text-slate-400 uppercase">Medicamentos</span>
            <span class="text-slate-700">{{ $crianca->medicamentos ?: 'Nenhum' }}</span>
        </div>
    </div>

    {{-- Bloco 3: Filiação (Substituindo Fieldset por Cards) --}}
    <div class="pt-6 border-t border-slate-100">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2">
            <ion-icon name="people-outline"></ion-icon> Filiação / Responsáveis
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Card Mãe --}}
            @if($crianca->mae)
            <div class="flex items-center p-3 border border-slate-200 rounded-xl hover:bg-slate-50 transition">
                <div class="w-14 h-14 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                    @if($crianca->mae && $crianca->mae->foto)
                        <img src="{{ asset('storage/' . $crianca->mae->foto) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300"><ion-icon name="woman" size="large"></ion-icon></div>
                    @endif
                </div>
                <a href="{{ route('admin.mae.show', $crianca->mae->id) }}">
                    <div class="ml-4 flex-1">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase">Mãe</span>
                        <span class="block font-bold text-slate-700">{{ $crianca->mae->nome ?? 'Não cadastrada' }}</span>
                    </div>
                </a>
            </div>
            @endif

            {{-- Card Pai --}}
            @if($crianca->pai)
            <div class="flex items-center p-3 border border-slate-200 rounded-xl hover:bg-slate-50 transition">
                
                <div class="w-14 h-14 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                    @if($crianca->pai && $crianca->pai->foto)
                        <img src="{{ asset('storage/' . $crianca->pai->foto) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300"><ion-icon name="man" size="large"></ion-icon></div>
                    @endif
                </div>

                <a href="{{ route('admin.pai.show', $crianca->pai->id) }}">
                    <div class="ml-4 flex-1">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase">Pai</span>
                        <span class="block font-bold text-slate-700">{{ $crianca->pai->nome ?? 'Não cadastrado' }}</span>
                    </div>
                </a>
                
            </div>
            @endif
        </div>
    </div>
</div>