@php
    use App\Enums\Sexo;

    $coordenador = $coordenador ?? null;

    $sexoSelecionado = old(
        'sexo',
        $coordenador?->sexo instanceof Sexo
            ? $coordenador->sexo->value
            : $coordenador?->sexo
    );
@endphp

@if($errors->any())
    <div class="mb-8 flex items-center gap-4 bg-rose-50 border-l-4 border-rose-500 p-4 rounded-2xl shadow-sm">
        <div class="flex-shrink-0 w-10 h-10 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center">
            <ion-icon name="alert-circle" class="text-2xl"></ion-icon>
        </div>
        <div>
            <h3 class="text-sm font-black text-rose-800 uppercase tracking-widest">Ops! Verifique os dados</h3>
            <p class="text-xxs font-bold text-rose-600/80 uppercase tracking-tighter italic">Há {{ $errors->count() }} campos que precisam de sua atenção.</p>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

    <div class="md:col-span-2 flex flex-col md:flex-row items-center gap-8 p-6 bg-slate-50/50 rounded-[2rem] border border-dashed border-slate-200 mb-4">
        <div class="relative group">
            <div class="w-32 h-32 rounded-3xl overflow-hidden bg-white shadow-inner border-4 border-white ring-1 ring-slate-200">
                @if(isset($coordenador) && $coordenador->foto)
                    <img src="{{ asset('storage/' . $coordenador->foto) }}" class="w-full h-full object-cover grayscale-[0.3] group-hover:grayscale-0 transition-all">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                        <ion-icon name="camera-outline" class="text-4xl"></ion-icon>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="flex-1 space-y-2 text-center md:text-left">
            <label for="foto" class="text-xxs font-black uppercase tracking-widest text-slate-400">Foto de Perfil</label>
            <input type="file" name="foto" id="foto" accept="image/*" 
                class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xxs file:font-black file:uppercase file:tracking-widest file:bg-slate-900 file:text-white hover:file:bg-indigo-600 transition-all cursor-pointer">
            <p class="text-[10px] text-slate-400 font-medium">Formatos aceitos: JPG, PNG. Tamanho máx: 10MB</p>
            @error('foto') <p class="text-xxs font-bold text-rose-500 uppercase mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="space-y-1">
        <label for="nome" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">Nome Completo</label>
        <div class="relative">
            <input type="text" name="nome" id="nome" value="{{ old('nome', $coordenador->nome ?? '') }}" 
                class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
        </div>
        @error('nome') <p class="text-xxs font-bold text-rose-500 uppercase mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-1">
        <label for="funcao" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">Função na Coordenação</label>
        <input type="text" name="funcao" id="funcao" value="{{ old('funcao', $coordenador->funcao ?? '') }}" 
            placeholder="Ex: Coordenador Geral"
            class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
        @error('funcao') <p class="text-xxs font-bold text-rose-500 uppercase mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-1">
        <label for="telefone" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">WhatsApp / Telefone</label>
        <input type="text" name="telefone" id="telefone" value="{{ old('telefone', $coordenador->telefone ?? '') }}" 
            class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
        @error('telefone') <p class="text-xxs font-bold text-rose-500 uppercase mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-1">
        <label for="email" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">E-mail Profissional</label>
        <input type="email" name="email" id="email" value="{{ old('email', $coordenador->email ?? '') }}" 
            class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
        @error('email') <p class="text-xxs font-bold text-rose-500 uppercase mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-1">
        <label for="dt_nasc" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">Data de Nascimento</label>
        <input type="date" name="dt_nasc" id="dt_nasc" 
            value="{{ old('dt_nasc', $coordenador?->dt_nasc ? \Carbon\Carbon::parse($coordenador->dt_nasc)->format('Y-m-d') : '') }}"
            class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
        @error('dt_nasc') <p class="text-xxs font-bold text-rose-500 uppercase mt-1">{{ $message }}</p> @enderror
    </div>

    <!-- SEXO -->
    <div class="space-y-1">
        <label for="sexo" class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Sexo</label>
        <select name="sexo" id="sexo" class="w-full bg-slate-50 border-none rounded-2xl p-4 font-bold text-slate-700 focus:ring-4 focus:ring-violet-100 transition-all">
            <option value="">Selecione</option>
            @foreach (Sexo::cases() as $sexo)
                <option value="{{ $sexo->value }}" {{ $sexoSelecionado == $sexo->value ? 'selected' : '' }}>
                    {{ $sexo->label() }}
                </option>
            @endforeach
        </select>
        @error('sexo') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
    </div>

    <div class="md:col-span-2 space-y-1">
        <label for="igreja_id" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">Unidade / Igreja</label>
        <select name="igreja_id" id="igreja_id" class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
            <option value="">Selecione a Igreja de atuação</option>
            @foreach ($igrejas as $igreja)
                <option value="{{ $igreja->id }}" {{ old('igreja_id', $coordenador->igreja_id ?? '') == $igreja->id ? 'selected' : '' }}>
                    {{ $igreja->nome }} 
                </option>
            @endforeach
        </select>
        @error('igreja_id') <p class="text-xxs font-bold text-rose-500 uppercase mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-indigo-50/30 rounded-[2.5rem] border border-indigo-100/50 mt-4">
        <div class="md:col-span-2">
            <h3 class="text-xxs font-black uppercase text-indigo-400 tracking-[0.2em] flex items-center gap-2">
                <ion-icon name="calendar-clear-outline"></ion-icon> Vigência Ministerial
            </h3>
        </div>
        
        <div class="space-y-1">
            <label for="dt_entrada" class="text-[10px] font-black uppercase text-indigo-300 ml-1">Data de Admissão</label>
            <input type="date" name="dt_entrada" id="dt_entrada" 
                value="{{ old('dt_entrada', $coordenador?->dt_entrada ? \Carbon\Carbon::parse($coordenador->dt_entrada)->format('Y-m-d') : '') }}" 
                class="w-full rounded-xl border-indigo-100 bg-white px-4 py-3 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-indigo-500/10">
        </div>

        <div class="space-y-1">
            <label for="dt_saida" class="text-[10px] font-black uppercase text-indigo-300 ml-1">Data de Encerramento</label>
            <input type="date" name="dt_saida" id="dt_saida"  
                value="{{ old('dt_saida', $coordenador?->dt_saida ? \Carbon\Carbon::parse($coordenador->dt_saida)->format('Y-m-d') : '') }}" 
                class="w-full rounded-xl border-indigo-100 bg-white px-4 py-3 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-indigo-500/10">
        </div>
    </div>

    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-slate-900 rounded-[2.5rem] mt-4 shadow-xl shadow-slate-200">
        <div class="md:col-span-2 flex justify-between items-center">
            <h3 class="text-xxs font-black uppercase text-slate-400 tracking-[0.2em] flex items-center gap-2">
                <ion-icon name="lock-closed-outline" class="text-indigo-400"></ion-icon> Credenciais de Acesso
            </h3>
            @if(isset($coordenador))
                <span class="text-[9px] font-black uppercase text-amber-400 tracking-tighter italic">Preencha apenas para alterar</span>
            @endif
        </div>

        <div class="space-y-1">
            <label for="password" class="text-[10px] font-black uppercase text-slate-500 ml-1">Nova Senha</label>
            <input type="password" name="password" id="password" autocomplete="new-password"
                class="w-full rounded-xl border-transparent bg-white/10 px-4 py-3 text-sm font-bold text-white focus:bg-white focus:text-slate-800 focus:ring-4 focus:ring-indigo-500/50 transition-all placeholder:text-slate-600"
                placeholder="••••••••">
        </div>

        <div class="space-y-1">
            <label for="password_confirmation" class="text-[10px] font-black uppercase text-slate-500 ml-1">Confirmar Senha</label>
            <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                class="w-full rounded-xl border-transparent bg-white/10 px-4 py-3 text-sm font-bold text-white focus:bg-white focus:text-slate-800 focus:ring-4 focus:ring-indigo-500/50 transition-all placeholder:text-slate-600"
                placeholder="••••••••">
        </div>
    </div>
</div>