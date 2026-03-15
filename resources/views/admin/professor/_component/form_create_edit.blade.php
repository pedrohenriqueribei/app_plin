@php
    use App\Enums\Sexo;
    $sexoSelecionado = old('sexo', $professor->sexo?->value ?? '');
@endphp

@if($errors->any())
    <div class="mb-8 flex items-center gap-4 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-2xl shadow-sm animate-pulse">
        <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center">
            <ion-icon name="alert-circle" class="text-2xl"></ion-icon>
        </div>
        <div>
            <h3 class="text-xxs font-black text-emerald-800 uppercase tracking-widest">Ajuste Necessário</h3>
            <p class="text-[10px] font-bold text-emerald-600/80 uppercase tracking-tighter italic">Verifique os campos destacados abaixo.</p>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

    <div class="space-y-1">
        <label for="nome" class="text-xxs font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Nome do Professor</label>
        <div class="relative">
            <input type="text" name="nome" id="nome" value="{{ old('nome', $professor->nome ?? '') }}" 
                class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all placeholder:font-normal"
                placeholder="Ex: Maria Silva">
        </div>
        @error('nome') <p class="text-xxs font-bold text-rose-500 uppercase mt-1 ml-1">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-1">
        <label class="text-xxs font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Fotografia</label>
        <div class="flex items-center gap-4 p-2 bg-slate-50 rounded-2xl border border-slate-100">
            @if(isset($professor) && $professor->foto)
                <div class="w-12 h-12 rounded-xl overflow-hidden shadow-sm ring-2 ring-white">
                    <img src="{{ asset('storage/' . $professor->foto) }}" class="w-full h-full object-cover">
                </div>
            @else
                <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-slate-300">
                    <ion-icon name="person-circle-outline" class="text-3xl"></ion-icon>
                </div>
            @endif
            <input type="file" name="foto" id="foto" accept="image/*"
                class="block w-full text-[10px] text-slate-400 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xxs file:font-black file:uppercase file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 transition-all cursor-pointer">
        </div>
        @error('foto') <p class="text-xxs font-bold text-rose-500 uppercase mt-1 ml-1">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-1">
        <label for="telefone" class="text-xxs font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Telefone / Celular</label>
        <input type="text" name="telefone" id="telefone" value="{{ old('telefone', $professor->telefone ?? '') }}" 
            class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
        @error('telefone') <p class="text-xxs font-bold text-rose-500 uppercase mt-1 ml-1">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-1">
        <label for="email" class="text-xxs font-black uppercase tracking-[0.2em] text-slate-400 ml-1">E-mail Pessoal</label>
        <input type="email" name="email" id="email" value="{{ old('email', $professor->email ?? '') }}" 
            class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
        @error('email') <p class="text-xxs font-bold text-rose-500 uppercase mt-1 ml-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div class="space-y-1">
            <label for="dt_nasc" class="text-xxs font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Nascimento</label>
            <input type="date" name="dt_nasc" id="dt_nasc" value="{{ old('dt_nasc', $professor->dt_nasc ?? '') }}" 
                class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-emerald-500/10 transition-all">
        </div>
        <div class="space-y-2 group">
            <label for="sexo" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1 transition-colors group-focus-within:text-violet-500">
                Gênero / Sexo
            </label>
            
            <div class="relative">
                <select name="sexo" id="sexo" 
                    class="w-full bg-white border border-slate-200 text-slate-700 text-sm rounded-2xl focus:ring-4 focus:ring-violet-100 focus:border-violet-400 block p-3 appearance-none transition-all cursor-pointer font-bold shadow-sm">
                    
                    <option value="" disabled {{ !$sexoSelecionado ? 'selected' : '' }}>Selecione uma opção</option>

                    @foreach (Sexo::cases() as $sexo)
                        <option value="{{ $sexo->value }}"
                            {{ $sexoSelecionado == $sexo->value ? 'selected' : '' }}>
                            {{ $sexo->label() }}
                        </option>
                    @endforeach
                </select>

                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                    <ion-icon name="chevron-down-outline" class="text-lg"></ion-icon>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100 group transition-all hover:bg-white hover:shadow-md">
        <div class="flex flex-col">
            <label for="apoio" class="text-xs font-black text-slate-700 uppercase tracking-widest cursor-pointer">
                Função de Apoio
            </label>
            <span class="text-[10px] text-slate-400 font-medium">Este professor atua como suporte em sala?</span>
        </div>

        <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" name="apoio" id="apoio" value="1" class="sr-only peer"
                {{ old('apoio', $professor->apoio ?? false) ? 'checked' : '' }}>
            
            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-violet-100 rounded-full peer 
                        peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] 
                        after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 
                        after:border after:rounded-full after:h-5 after:w-5 after:transition-all 
                        peer-checked:bg-gradient-to-r peer-checked:from-violet-500 peer-checked:to-indigo-600 shadow-inner">
            </div>
        </label>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:col-span-2">
        <div class="space-y-1">
            <label class="text-xxs font-black uppercase tracking-[0.2em] text-emerald-500 ml-1 flex items-center gap-1">
                <ion-icon name="business"></ion-icon> Unidade Ministerial
            </label>
            <select name="igreja_id" id="igreja" 
                class="w-full rounded-2xl border-emerald-100 bg-emerald-50/30 px-4 py-3 text-sm font-bold text-emerald-700 focus:ring-4 focus:ring-emerald-500/10 transition-all cursor-pointer shadow-inner">
                <option value="">Selecione a igreja</option>
                @foreach ($igrejas as $igreja)
                    <option value="{{ $igreja->id }}" {{ (old('igreja_id', $professor->igreja_id ?? '') == $igreja->id) ? 'selected' : '' }}>{{ $igreja->nome }}</option>
                @endforeach
            </select>
        </div>

        <div class="space-y-1">
            <label for="classe" class="text-xxs font-black uppercase tracking-[0.2em] text-emerald-500 ml-1 flex items-center gap-1">
                <ion-icon name="school"></ion-icon> Classe Designada
            </label>
            <select name="classe_id" id="classe"
                class="w-full rounded-2xl border-emerald-100 bg-emerald-50/30 px-4 py-3 text-sm font-bold text-emerald-700 focus:ring-4 focus:ring-emerald-500/10 transition-all cursor-pointer shadow-inner">
                <option value="">Selecione a classe</option>
                @if(isset($classes))
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ (old('classe_id', $professor->classe_id ?? '') == $classe->id) ? 'selected' : '' }}>{{ $classe->nome }}</option>
                    @endforeach
                @endif
            </select>
            @error('classe_id') <p class="text-xxs font-bold text-rose-500 uppercase mt-1 ml-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="md:col-span-2 p-6 bg-slate-50/50 rounded-[2.5rem] border border-slate-100 mt-4 relative overflow-hidden">
        <div class="absolute -right-6 -bottom-6 text-slate-100 text-8xl">
            <ion-icon name="time"></ion-icon>
        </div>
        <h3 class="text-xxs font-black uppercase text-slate-400 tracking-[0.3em] mb-6 flex items-center gap-2">
            <ion-icon name="stats-chart-outline" class="text-emerald-500"></ion-icon> Jornada no Ministério
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
            <div class="space-y-1">
                <label for="dt_entrada" class="text-[10px] font-black uppercase text-emerald-600 ml-1">Data de Entrada</label>
                <input type="date" name="dt_entrada" id="dt_entrada" value="{{ old('dt_entrada', $professor->dt_entrada ?? '') }}" 
                    class="w-full rounded-xl border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-600 focus:ring-2 focus:ring-emerald-500/10">
            </div>
            <div class="space-y-1">
                <label for="dt_saida" class="text-[10px] font-black uppercase text-rose-400 ml-1">Data de Saída</label>
                <input type="date" name="dt_saida" id="dt_saida" value="{{ old('dt_saida', $professor->dt_saida ?? '') }}" 
                    class="w-full rounded-xl border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-600 focus:ring-2 focus:ring-emerald-500/10">
            </div>
        </div>
    </div>

    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 p-8 bg-slate-900 rounded-[2.5rem] mt-4 shadow-xl shadow-emerald-100/20">
        <div class="md:col-span-2 flex justify-between items-center mb-2">
            <h3 class="text-xxs font-black uppercase text-emerald-400 tracking-[0.3em] flex items-center gap-2">
                <ion-icon name="key-outline"></ion-icon> Segurança
            </h3>
            <span class="text-[9px] font-black uppercase text-slate-500 tracking-tighter">Criptografia Ativa</span>
        </div>

        <div class="space-y-1">
            <label for="password" class="text-[10px] font-black uppercase text-slate-500 ml-1">Senha de Acesso</label>
            <input type="password" name="password" id="password" autocomplete="new-password" placeholder="••••••••"
                class="w-full rounded-xl border-transparent bg-white/10 px-4 py-2 text-sm font-bold text-white focus:bg-white focus:text-slate-800 transition-all">
        </div>

        <div class="space-y-1">
            <label for="password_confirmation" class="text-[10px] font-black uppercase text-slate-500 ml-1">Repetir Senha</label>
            <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" placeholder="••••••••"
                class="w-full rounded-xl border-transparent bg-white/10 px-4 py-2 text-sm font-bold text-white focus:bg-white focus:text-slate-800 transition-all">
        </div>
    </div>
</div>

@section('scripts')
    <script>
        document.getElementById('igreja').addEventListener('change', function() {
            let igrejaId = this.value;
            let classeSelect = document.getElementById('classe');
            
            // Feedback visual de carregamento
            classeSelect.innerHTML = '<option value="">Carregando classes...</option>';
            classeSelect.classList.add('opacity-50');

            fetch('/admin/classes-igreja/' + igrejaId)
                .then(response => response.json())
                .then(data => {
                    classeSelect.classList.remove('opacity-50');
                    classeSelect.innerHTML = '<option value="">Selecione a classe</option>';
                    data.forEach(classe => {
                        classeSelect.innerHTML += `<option value="${classe.id}">${classe.nome}</option>`;
                    });
                })
                .catch(() => {
                    classeSelect.innerHTML = '<option value="">Erro ao carregar</option>';
                    classeSelect.classList.remove('opacity-50');
                });
        });
    </script>
@endsection