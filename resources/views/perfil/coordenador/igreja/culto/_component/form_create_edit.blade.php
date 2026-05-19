<div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

    <div class="w-full">
        <label for="nome" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Nome do Culto</label>
        <input type="text" name="nome" id="nome" 
               placeholder="Ex: Culto da Família" 
               value="{{ old('nome', $culto->nome ?? '') }}" 
               class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
        @error('nome') <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span> @enderror
    </div>

    <div class="w-full">
        <label for="descricao" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Descrição Curta</label>
        <input type="text" name="descricao" id="descricao" 
               placeholder="Breve resumo do culto"
               value="{{ old('descricao', $culto->descricao ?? '') }}" 
               class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
        @error('descricao') <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span> @enderror
    </div>

    <div class="w-full">
        <label for="dia_da_semana" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Dia da Semana</label>
        <div class="relative">
            <select name="dia_da_semana" id="dia_da_semana" 
                    class="appearance-none block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                <option value="" disabled selected>Selecione o dia</option>
                @foreach(App\Enums\DiaSemana::cases() as $dia_da_semana)
                    <option value="{{ $dia_da_semana->value }}" {{ old('dia_da_semana', $culto->dia_da_semana->value ?? '') == $dia_da_semana->value ? 'selected' : '' }}>
                        {{ $dia_da_semana->label() }}
                    </option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                <ion-icon name="arrow-dropdown"></ion-icon>
            </div>
        </div>
        @error('dia_da_semana') <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span> @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="hr_inicio" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Início</label>
            <input type="time" name="hr_inicio" id="hr_inicio" 
                   value="{{ old('hr_inicio', $culto->hr_inicio ?? '') }}" 
                   class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none text-center">
            @error('hr_inicio') <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="hr_fim" class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-1 ml-1">Término</label>
            <input type="time" name="hr_fim" id="hr_fim" 
                   value="{{ old('hr_fim', $culto->hr_fim ?? '') }}" 
                   class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50/50 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none text-center">
            @error('hr_fim') <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="block text-[11px] uppercase font-black text-slate-400 tracking-widest mb-3 ml-1">Banner do Culto</label>
        
        <div class="flex flex-col md:flex-row items-center gap-6 p-6 rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50/30">
            @if(isset($culto) && $culto->banner)
                <div class="relative group">
                    <img src="{{ asset('storage/' . $culto->banner) }}" alt="Banner" class="w-32 h-32 object-cover rounded-2xl shadow-md">
                    <div class="absolute inset-0 bg-black/40 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="text-white text-[10px] font-bold uppercase">Atual</span>
                    </div>
                </div>
            @endif

            <div class="flex-1 w-full text-center md:text-left">
                <input type="file" name="banner" id="banner" accept="image/*" 
                       class="block w-full text-sm text-slate-500 
                              file:mr-4 file:py-2 file:px-6 
                              file:rounded-full file:border-0 
                              file:text-[10px] file:font-black file:uppercase file:tracking-widest
                              file:bg-blue-600 file:text-white 
                              hover:file:bg-blue-700 transition-all cursor-pointer">
                <p class="mt-2 text-[11px] text-slate-400 font-medium">Arquivos suportados: JPG, PNG. Tamanho máx: 10MB</p>
            </div>
        </div>
        @error('banner') <span class="text-rose-500 text-xs font-bold mt-1 ml-1">{{ $message }}</span> @enderror
    </div>

    <input type="hidden" name="igreja_id" value="{{ $igreja->id }}">
</div>