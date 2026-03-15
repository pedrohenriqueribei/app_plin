@php
    use App\Enums\Sexo;
    // Garantimos que pegamos apenas o 'value' (string/char) do Enum
    $sexoSelecionado = old('sexo', $professor->sexo instanceof Sexo ? $professor->sexo->value : $professor->sexo);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

    {{-- Seção de Foto --}}
    <div class="md:col-span-2 flex flex-col md:flex-row items-center gap-6 p-4 bg-slate-50 rounded-2xl border border-slate-100 mb-2">
        
        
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
    </div>

    {{-- Nome Completo --}}
    <div class="space-y-1">
        <label for="nome" class="block text-sm font-bold text-slate-700 uppercase">Nome Completo</label>
        <input type="text" name="nome" id="nome" value="{{ old('nome', $professor->nome ?? '') }}" 
            class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-4 focus:ring-purple-500/10 focus:border-purple-500 outline-none transition-all text-slate-600 font-medium">
        @error('nome') <span class="text-red-500 text-xs font-medium">{{ $message }}</span> @enderror
    </div>

    {{-- Email --}}
    <div class="space-y-1">
        <label for="email" class="block text-sm font-bold text-slate-700 uppercase">Email Institucional</label>
        <input type="email" name="email" id="email" value="{{ old('email', $professor->email ?? '') }}" 
            class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-4 focus:ring-purple-500/10 focus:border-purple-500 outline-none transition-all text-slate-600 font-medium">
        @error('email') <span class="text-red-500 text-xs font-medium">{{ $message }}</span> @enderror
    </div>

    {{-- Telefone --}}
    <div class="space-y-1">
        <label for="telefone" class="block text-sm font-bold text-slate-700 uppercase">Telefone / WhatsApp</label>
        <input type="text" name="telefone" id="telefone" value="{{ old('telefone', $professor->telefone ?? '') }}" 
            class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-4 focus:ring-purple-500/10 focus:border-purple-500 outline-none transition-all text-slate-600 font-medium">
        @error('telefone') <span class="text-red-500 text-xs font-medium">{{ $message }}</span> @enderror
    </div>

    {{-- Data de Nascimento --}}
    <div class="space-y-1">
        <label for="dt_nasc" class="block text-sm font-bold text-slate-700 uppercase">Data de Nascimento</label>
        <input type="date" name="dt_nasc" id="dt_nasc" value="{{ old('dt_nasc', $professor->dt_nasc ?? '') }}" 
            class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-4 focus:ring-purple-500/10 focus:border-purple-500 outline-none transition-all text-slate-600 font-medium">
        @error('dt_nasc') <span class="text-red-500 text-xs font-medium">{{ $message }}</span> @enderror
    </div>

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

    {{-- Estado Civil 
    <div class="space-y-1">
        <label for="estado_civil" class="block text-sm font-bold text-slate-700 uppercase">Estado Civil</label>
        <select name="estado_civil" id="estado_civil" 
            class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-4 focus:ring-purple-500/10 focus:border-purple-500 outline-none transition-all text-slate-600 font-medium appearance-none cursor-pointer">
            <option value="" disabled>Selecione</option>
            @foreach(App\Enums\EstadoCivil::cases() as $estado_civil)
                <option value="{{ $estado_civil->value }}" {{ old('estado_civil', $professor->estado_civil ?? '') == $estado_civil->value ? 'selected' : '' }}> 
                    {{ $estado_civil->label() }} 
                </option>
            @endforeach
        </select>
    </div>
    --}}
    {{-- Igreja (Somente Leitura) --}}
    <div class="space-y-1">
        <label for="igreja_id" class="block text-sm font-bold text-slate-400 uppercase">Igreja (Sede)</label>
        <div class="flex items-center gap-2 px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed">
            <ion-icon name="business-outline"></ion-icon>
            <span class="font-medium">{{ $professor->igreja->nome ?? 'Não vinculada' }}</span>
        </div>
    </div>

    {{-- Período no Ministério --}}
    <fieldset class="md:col-span-2 p-6 bg-slate-50 rounded-2xl border border-slate-100 space-y-4">
        <legend class="px-4 text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Trajetória no Ministério</legend>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1">
                <label for="dt_entrada" class="text-xs font-bold text-slate-600 uppercase">Data de Entrada</label>
                <input type="date" name="dt_entrada" id="dt_entrada" value="{{ old('dt_entrada', $professor->dt_entrada ?? '') }}"
                    class="block w-full px-4 py-2 bg-white border border-slate-200 rounded-lg focus:border-purple-500 outline-none text-green-600 font-medium">
                @error('dt_entrada') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
            </div>
            <div class="space-y-1">
                <label for="dt_saida" class="text-xs font-bold text-slate-600 uppercase">Data de Saída (se houver)</label>
                <input type="date" name="dt_saida" id="dt_saida" value="{{ old('dt_saida', $professor->dt_saida ?? '') }}"
                    class="block w-full px-4 py-2 bg-white border border-slate-200 rounded-lg focus:border-purple-500 outline-none font-medium text-red-400">
            </div>
        </div>
    </fieldset>

    
    
    <input type="hidden" name="igreja_id" value="{{ $professor->igreja->id }}">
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