<div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

    <div class="md:col-span-2">
        <label for="nome" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Nome do Evento </label>
        <input type="text" name="nome" id="nome" 
               placeholder="Ex: Congresso de Crianças 2026" 
               value="{{ old('nome', $evento->nome ?? '') }}" 
               class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none">
        @error('nome') <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="descricao" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Descrição do Evento</label>
        <textarea name="descricao" id="descricao" rows="2"
                  class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none">{{ old('descricao', $evento->descricao ?? '') }}</textarea>
        @error('descricao') <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span> @enderror
    </div>

    <div class="md:col-span-2 mt-4">
        <h3 class="text-[10px] font-black uppercase text-green-400 tracking-[0.2em] border-b border-green-50 pb-2 mb-2">Configurações do evento</h3>
    </div>

    <div class="w-full">
        <label for="tipo_evento" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Tipo do Evento</label>
        <select name="tipo_evento" id="tipo_evento" 
                class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none appearance-none">
            <option value="" disabled {{ !isset($evento) ? 'selected' : '' }}>Selecione o tipo</option>
            @foreach(App\Enums\TipoEvento::cases() as $tipo_evento)
                <option value="{{ $tipo_evento->value }}" {{ old('tipo_evento', $evento->tipo_evento ?? '') == $tipo_evento->value ? 'selected' : '' }}>
                    {{ $tipo_evento->label() }}
                </option>
            @endforeach
        </select>
        @error('tipo_evento') <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span> @enderror
    </div>

    <div class="w-full">
        <label for="taxa_inscricao" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Taxa de Inscrição (R$)</label>
        <div class="relative">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">R$</span>
            <input type="text" name="taxa_inscricao" id="taxa_inscricao"
                   placeholder="0,00"
                   value="{{ old('taxa_inscricao', isset($evento) ? number_format($evento->taxa_inscricao, 2, ',', '.') : '') }}" 
                   class="valor-monetario block w-full pl-12 pr-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-bold focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none">
        </div>
        @error('taxa_inscricao') <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span> @enderror
    </div>

    <div class="w-full">
        <!-- Idade mínima -->
        <label for="idade_min" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">
            Idade Mínima
        </label>
        <input type="number" name="idade_min" id="idade_min" min="0" max="11"
            placeholder="Para participar do evento"
            value="{{ old('idade_min', isset($evento) ? $evento->idade_min : '') }}"
            class="block w-full pl-12 pr-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-bold focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none">
        @error('idade_min')
            <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span>
        @enderror
    </div>

    <!-- Idade máxima -->
    <div class="w-full">
        <label for="idade_max" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">
            Idade Máxima
        </label>
        <input type="number" name="idade_max" id="idade_max" min="0" max="11"
            placeholder="Para participar do evento"
            value="{{ old('idade_max', isset($evento) ? $evento->idade_max : '') }}"
            class="block w-full pl-12 pr-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-bold focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none">
        @error('idade_max')
            <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span>
        @enderror
    </div>

    <!-- Parcelamento -->
    <div class="w-full">
        <label for="parcelamento" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">
            Aceita parcelamento em: (vezes)
        </label>
        <input type="number" name="parcelamento" id="parcelamento" min="1" max="12"
            placeholder="Número de parcelas"
            value="{{ old('parcelamento', isset($evento) ? $evento->parcelamento : '') }}"
            class="block w-full pl-12 pr-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-bold focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none">
        @error('parcelamento')
            <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="local" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Local do Evento </label>
        <input type="text" name="local" id="local" 
               placeholder="Ex: igreja local" 
               value="{{ old('local', $evento->local ?? '') }}" 
               class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none">
        @error('local') <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span> @enderror
    </div>

    <div class="md:col-span-2 mt-4">
        <h3 class="text-[10px] font-black uppercase text-green-400 tracking-[0.2em] border-b border-green-50 pb-2 mb-2">Cronograma do Evento</h3>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="dt_inicio" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1">Data Início</label>
            <input type="date" name="dt_inicio" id="dt_inicio"
                   value="{{ old('dt_inicio', isset($evento) && $evento->dt_inicio ? $evento->dt_inicio->format('Y-m-d') : '') }}"
                   class="block w-full px-3 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none">
        </div>
        <div>
            <label for="hr_inicio" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1">Hora Início</label>
            <input type="time" name="hr_inicio" id="hr_inicio" 
                   value="{{ old('hr_inicio', isset($evento) && $evento->hr_inicio ? $evento->hr_inicio?->format('H:i') : '') }}" 
                   class="block w-full px-3 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none">
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="dt_fim" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1">Data Término</label>
            <input type="date" name="dt_fim" id="dt_fim"
                   value="{{ old('dt_fim', isset($evento) && $evento->dt_fim ? $evento->dt_fim->format('Y-m-d') : '') }}"
                   class="block w-full px-3 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none">
        </div>
        <div>
            <label for="hr_fim" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1">Hora Término</label>
            <input type="time" name="hr_fim" id="hr_fim" 
                   value="{{ old('hr_fim', isset($evento) && $evento->hr_fim ? $evento->hr_fim?->format('H:i') : '') }}" 
                   class="block w-full px-3 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none">
        </div>
    </div>

    <div class="md:col-span-2 mt-4">
        <h3 class="text-[10px] font-black uppercase text-emerald-400 tracking-[0.2em] border-b border-emerald-50 pb-2 mb-2">Período de Inscrição</h3>
    </div>

    <div class="w-full">
        <label for="dt_inicio_inscricoes" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Início das Inscrições</label>
        <input type="date" name="dt_inicio_inscricoes" id="dt_inicio_inscricoes"
               value="{{ old('dt_inicio_inscricoes', isset($evento) && $evento->dt_inicio_inscricoes ? $evento->dt_inicio_inscricoes->format('Y-m-d') : '') }}"
               class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-emerald-50/20 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all outline-none">
    </div>

    <div class="w-full">
        <label for="dt_limite_inscricoes" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Limite de Inscrições</label>
        <input type="date" name="dt_limite_inscricoes" id="dt_limite_inscricoes"
               value="{{ old('dt_limite_inscricoes', isset($evento) && $evento->dt_limite_inscricoes ? $evento->dt_limite_inscricoes->format('Y-m-d') : '') }}"
               class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-rose-50/20 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-rose-500/10 focus:border-rose-500 transition-all outline-none">
    </div>

    <div class="md:col-span-2">
        <label for="checkin_somente_inscritos" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Regra de Check-in</label>
        <select name="checkin_somente_inscritos" id="checkin_somente_inscritos" 
                class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-500 transition-all outline-none appearance-none">
            <option value="1" {{ old('checkin_somente_inscritos', $evento->checkin_somente_inscritos ?? null) == "1" ? 'selected' : '' }}>
                Bloquear: Apenas crianças inscritas
            </option>

            <option value="0" {{ old('checkin_somente_inscritos', $evento->checkin_somente_inscritos ?? null) == "0" ? 'selected' : '' }}>
                Livre: Qualquer criança (mesmo sem inscrição)
            </option>

        </select>
    </div>

    <div class="md:col-span-2 mt-4">
        <label class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-3 ml-1">Banner do Evento</label>
        <div class="flex flex-col md:flex-row items-center gap-6 p-6 rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50/30">
            
            <div class="w-40 h-40 rounded-[2.5rem] overflow-hidden border-4 border-slate-50 shadow-inner bg-slate-100">
                    <img id="preview" src="{{ isset($evento) && $evento->banner ? asset('storage/' . $evento->banner) : asset('img/default-user.png') }}" 
                         class="w-full h-full object-cover transition-transform group-hover:scale-110">
                </div>
            <div class="flex-1 w-full text-center md:text-left">
                <input type="file" name="banner" id="banner" accept="image/*" onchange="previewImage(event)"
                       class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-6 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-green-600 file:text-white hover:file:bg-green-700 transition-all cursor-pointer">
                <p class="mt-2 text-[10px] text-slate-400 font-bold uppercase tracking-tighter">Não carregar para manter o atual • Máx: 10MB</p>
            </div>
        </div>
    </div>
</div>

{{-- JS para Preview de Imagem Instantâneo --}}
@section('scripts')
    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function(){
                var output = document.getElementById('preview');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection