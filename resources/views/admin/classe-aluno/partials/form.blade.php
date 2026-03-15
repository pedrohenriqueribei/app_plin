<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Nome da Classe --}}
    <div class="space-y-1">
        <label for="nome" class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Nome da Classe</label>
        <input type="text" name="nome" id="nome" 
            class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none text-slate-600 font-medium" 
            placeholder="Ex: Primários"
            value="{{ old('nome', $classeAluno->nome ?? '') }}">
        @error('nome') <p class="text-red-500 text-xs mt-1 font-medium italic">{{ $message }}</p> @enderror
    </div>

    {{-- Igreja Vinculada --}}
    <div class="space-y-1">
        <label for="igreja_id" class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Igreja / Unidade</label>
        <div class="relative">
            <select name="igreja_id" id="igreja_id" 
                class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl appearance-none focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none text-slate-600 font-medium cursor-pointer">
                <option value="">Selecione uma Igreja</option> 
                @foreach ($igrejas as $igreja)
                    <option value="{{ $igreja->id }}" {{ old('igreja_id', $classeAluno->igreja_id ?? '') == $igreja->id ? 'selected' : '' }}>
                        {{ $igreja->nome }} 
                    </option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                <ion-icon name="chevron-down-outline"></ion-icon>
            </div>
        </div>
        @error('igreja_id') <p class="text-red-500 text-xs mt-1 font-medium italic">{{ $message }}</p> @enderror
    </div>

    {{-- Foto da Classe --}}
    <div class="md:col-span-2 space-y-3 p-4 bg-orange-50/50 rounded-2xl border border-orange-100">
        <label class="block text-sm font-bold text-orange-800 uppercase tracking-wide items-center gap-2">
            <ion-icon name="image-outline"></ion-icon> Identidade Visual da Classe
        </label>
        
        <div class="flex flex-col md:flex-row items-center gap-6">
            @if(isset($classeAluno) && $classeAluno->foto)
                <div class="relative group">
                    <img src="{{ asset('storage/' . $classeAluno->foto) }}" class="w-24 h-24 object-cover rounded-xl shadow-md border-2 border-white">
                    <div class="absolute -top-2 -right-2 bg-green-500 text-white p-1 rounded-full shadow-sm">
                        <ion-icon name="checkmark-circle"></ion-icon>
                    </div>
                </div>
            @endif

            <div class="flex-1 w-full">
                <input type="file" name="foto" id="foto" accept="image/*"
                    class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-orange-500 file:text-white hover:file:bg-orange-600 file:cursor-pointer transition-all">
                <p class="mt-2 text-[11px] text-orange-600/70 font-medium uppercase tracking-tight">Formatos aceitos: JPG, PNG, WEBP. Recomendado: 600x600px</p>
            </div>
        </div>
        @error('foto') <p class="text-red-500 text-xs mt-1 font-medium italic">{{ $message }}</p> @enderror
    </div>

    {{-- Descrição --}}
    <div class="md:col-span-2 space-y-1">
        <label for="descricao" class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Descrição / Observações</label>
        <textarea name="descricao" id="descricao" rows="2"
            class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none text-slate-600 font-medium"
            placeholder="Breve descrição dos objetivos desta classe...">{{ old('descricao', $classeAluno->descricao ?? '') }}</textarea>
        @error('descricao') <p class="text-red-500 text-xs mt-1 font-medium italic">{{ $message }}</p> @enderror
    </div>

    {{-- Faixa Etária (Lado a Lado) --}}
    <div class="grid grid-cols-2 gap-4 md:col-span-1 p-4 bg-slate-50 rounded-2xl border border-slate-100">
        <div class="col-span-2 mb-1">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Faixa Etária</span>
        </div>
        <div class="space-y-1">
            <label for="idade_min" class="text-xs font-bold text-slate-600 uppercase">Mínima</label>
            <input type="number" name="idade_min" id="idade_min" 
                class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:border-orange-500 outline-none text-slate-600" 
                value="{{ old('idade_min', $classeAluno->idade_min ?? '') }}">
        </div>
        <div class="space-y-1">
            <label for="idade_max" class="text-xs font-bold text-slate-600 uppercase">Máxima</label>
            <input type="number" name="idade_max" id="idade_max" 
                class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:border-orange-500 outline-none text-slate-600" 
                value="{{ old('idade_max', $classeAluno->idade_max ?? '') }}">
        </div>
    </div>

    {{-- Capacidade Alunos (Lado a Lado) --}}
    <div class="grid grid-cols-2 gap-4 md:col-span-1 p-4 bg-slate-50 rounded-2xl border border-slate-100">
        <div class="col-span-2 mb-1">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Lotação de Alunos</span>
        </div>
        <div class="space-y-1">
            <label for="capacidade_min" class="text-xs font-bold text-slate-600 uppercase">Mínima</label>
            <input type="number" name="capacidade_min" id="capacidade_min" 
                class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:border-orange-500 outline-none text-slate-600" 
                value="{{ old('capacidade_min', $classeAluno->capacidade_min ?? '') }}">
        </div>
        <div class="space-y-1">
            <label for="capacidade_max" class="text-xs font-bold text-slate-600 uppercase">Máxima</label>
            <input type="number" name="capacidade_max" id="capacidade_max" 
                class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:border-orange-500 outline-none text-slate-600" 
                value="{{ old('capacidade_max', $classeAluno->capacidade_max ?? '') }}">
        </div>
    </div>
</div>