@php
    use App\Enums\Sexo;
    // Garantimos que pegamos apenas o 'value' (string/char) do Enum
    $sexoSelecionado = old('sexo', $professor->sexo instanceof Sexo ? $professor->sexo->value : $professor->sexo);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

    {{-- Nome Completo --}}
    <div class="space-y-1">
        <label for="nome" class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Nome do Professor</label>
        <input type="text" name="nome" id="nome" value="{{ old('nome', $professor->nome ?? '') }}" 
            class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-4 focus:ring-green-500/10 focus:border-green-500 outline-none transition-all text-slate-600 font-medium"
            placeholder="Ex: Maria Silva">
        @error('nome') <span class="text-red-500 text-xs font-medium italic">{{ $message }}</span> @enderror
    </div>

    {{-- Foto --}}
    <div class="flex flex-col items-center gap-4">
            <div class="relative group">
                <div class="w-40 h-40 rounded-[2.5rem] overflow-hidden border-4 border-slate-50 shadow-inner bg-slate-100">
                    <img id="preview" src="{{ $professor->foto ? asset('storage/' . $professor->foto) : asset('img/default-user.png') }}" 
                         class="w-full h-full object-cover transition-transform group-hover:scale-110">
                </div>
                <label for="foto" class="absolute -bottom-2 -right-2 w-12 h-12 bg-amber-400 rounded-2xl flex items-center justify-center text-white cursor-pointer shadow-lg hover:bg-amber-500 transition-all">
                    <ion-icon name="camera" class="text-xl"></ion-icon>
                    <input type="file" name="foto" id="foto" class="hidden" accept="image/*" 
                        onchange="document.getElementById('preview').src = window.URL.createObjectURL(this.files[0])">
                </label>
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Foto de Perfil</p>
            @error('foto') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
        </div>

    {{-- Telefone --}}
    <div class="space-y-1">
        <label for="telefone" class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Telefone</label>
        <input type="text" name="telefone" id="telefone" value="{{ old('telefone', $professor->telefone ?? '') }}" 
            class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-4 focus:ring-green-500/10 focus:border-green-500 outline-none transition-all text-slate-600 font-medium">
        @error('telefone') <span class="text-red-500 text-xs font-medium italic">{{ $message }}</span> @enderror
    </div>

    {{-- Email --}}
    <div class="space-y-1">
        <label for="email" class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $professor->email ?? '') }}" 
            class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-4 focus:ring-green-500/10 focus:border-green-500 outline-none transition-all text-slate-600 font-medium">
        @error('email') <span class="text-red-500 text-xs font-medium italic">{{ $message }}</span> @enderror
    </div>

    {{-- Data de Nascimento --}}
    <div class="space-y-1">
        <label for="dt_nasc" class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Nascimento</label>
        <input type="date" name="dt_nasc" id="dt_nasc" value="{{ old('dt_nasc', $professor->dt_nasc ?? '') }}" 
            class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-4 focus:ring-green-500/10 focus:border-green-500 outline-none transition-all text-slate-600 font-medium">
        @error('dt_nasc') <span class="text-red-500 text-xs font-medium italic">{{ $message }}</span> @enderror
    </div>

    {{-- Estado Civil 
    <div class="space-y-1">
        <label for="estado_civil" class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Estado Civil</label>
        <select name="estado_civil" id="estado_civil" class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-4 focus:ring-green-500/10 focus:border-green-500 outline-none text-slate-600 font-medium cursor-pointer">
            <option value=""  selected>Selecione</option>
            @foreach(App\Enums\EstadoCivil::cases() as $estado_civil)
                <option value="{{ $estado_civil->value }}" {{ old('estado_civil', $professor->estado_civil ?? '') == $estado_civil->value ? 'selected' : '' }}>
                    {{ $estado_civil->label() }}
                </option>
            @endforeach
        </select>
        @error('estado_civil') <span class="text-red-500 text-xs font-medium italic">{{ $message }}</span> @enderror
    </div>
    --}}

    {{-- SEXO --}}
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
    
    {{-- Igreja (Vinculada ao Coordenador) --}}
    <div class="space-y-1 md:col-span-2">
        <label class="block text-sm font-bold text-slate-400 uppercase tracking-widest">Unidade / Igreja</label>
        <div class="flex items-center gap-2 px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 select-none">
            <ion-icon name="business-outline" class="text-lg"></ion-icon>
            <span class="font-bold">
                @foreach ($igrejas as $igreja)
                    @if((old('igreja_id', $coordenador->igreja_id ?? '')) == $igreja->id) {{ $igreja->nome }} @endif
                @endforeach
            </span>
            <input type="hidden" name="igreja_id" value="{{ $coordenador->igreja_id ?? '' }}">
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
            <input type="hidden" name="apoio" value="0"> <!-- envia 0 se for desmarcado, ou então sobrescreve no input de baixo -->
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

    {{-- Período no Ministério --}}
    <fieldset class="md:col-span-2 p-6 bg-slate-50 rounded-2xl border border-slate-100 space-y-4">
        <legend class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">Histórico de Atividade</legend>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1">
                <label for="dt_entrada" class="text-xs font-bold text-green-600 uppercase">Data de Entrada</label>
                <input type="date" name="dt_entrada" id="dt_entrada" value="{{ old('dt_entrada', $professor->dt_entrada ?? '') }}" 
                    class="block w-full px-4 py-2 bg-white border border-slate-200 rounded-lg focus:border-green-500 outline-none text-slate-600 font-medium">
            </div>
            @error('dt_entrada') <span class="text-red-500 text-xs font-medium italic">{{ $message }}</span> @enderror
            <div class="space-y-1">
                <label for="dt_saida" class="text-xs font-bold uppercase text-red-400">Data de Saída</label>
                <input type="date" name="dt_saida" id="dt_saida" value="{{ old('dt_saida', $professor->dt_saida ?? '') }}"
                    class="block w-full px-4 py-2 bg-white border border-slate-200 rounded-lg focus:border-green-500 outline-none text-slate-600 font-medium">
            </div>
            @error('dt_saida') <span class="text-red-500 text-xs font-medium italic">{{ $message }}</span> @enderror
        </div>
    </fieldset>

    {{-- Seleção de Classes --}}
    <fieldset class="md:col-span-2 p-6 bg-green-50/30 rounded-2xl border border-green-100 space-y-4">
        <legend class="px-4 text-[10px] font-black text-green-600 uppercase tracking-[0.3em]">Atribuição de Classes</legend>
        <div class="space-y-2">
            <p class="text-[11px] text-green-700 font-medium mb-3 italic">Mantenha pressionado Ctrl/Cmd para selecionar mais de uma classe.</p>
            <select name="classe_alunos[]" id="classe_alunos" multiple 
                class="block w-full rounded-xl border border-green-200 shadow-sm focus:ring-4 focus:ring-green-500/10 focus:border-green-500 min-h-[12rem] bg-white p-3 text-slate-600 font-medium scrollbar-thin scrollbar-thumb-green-200">
                @foreach($classeAlunos as $classe)
                    <option value="{{ $classe->id }}" class="p-2 rounded-lg checked:bg-green-600 checked:text-white mb-1 transition-all"
                        {{ collect(old('classe_alunos', optional($professor)->classeAlunos?->pluck('id') ?? []))->contains($classe->id) ? 'selected' : '' }}>
                        {{ $classe->nome }}
                    </option>
                @endforeach
            </select>
        </div>
        @error('classe_alunos') <span class="text-red-500 text-xs font-medium">{{ $message }}</span> @enderror
    </fieldset>

    {{-- Senha --}}
    <fieldset class="md:col-span-2 p-6 border-2 border-dashed border-slate-200 rounded-2xl space-y-4">
        <legend class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">Credenciais de Acesso</legend>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1">
                <label for="password" class="text-xs font-bold text-slate-600 uppercase">Senha</label>
                <input type="password" name="password" id="password" autocomplete="new-password"
                    class="block w-full px-4 py-2 bg-white border border-slate-200 rounded-lg focus:border-green-500 outline-none text-slate-600">
            </div>
            @error('password') <span class="text-red-500 text-xs font-medium italic">{{ $message }}</span> @enderror
            <div class="space-y-1">
                <label for="password_confirmation" class="text-xs font-bold text-slate-600 uppercase">Confirmar Senha</label>
                <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                    class="block w-full px-4 py-2 bg-white border border-slate-200 rounded-lg focus:border-green-500 outline-none text-slate-600">
            </div>
            @error('password_confirmation') <span class="text-red-500 text-xs font-medium italic">{{ $message }}</span> @enderror
        </div>
    </fieldset>
</div>


{{-- JS para Preview de Imagem Instantâneo --}}
@section('scripts')
<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('preview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
            };
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection