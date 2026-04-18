<div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

    <div class="md:col-span-2 flex flex-col md:flex-row items-center gap-8 p-6 bg-slate-50/50 rounded-[2rem] border border-dashed border-slate-200 mb-4">
        <div class="relative group">
            <div class="w-32 h-32 rounded-3xl overflow-hidden bg-white shadow-inner border-4 border-white ring-1 ring-slate-200 flex items-center justify-center">
                @if(isset($igreja) && $igreja->logo)
                    <img src="{{ asset('storage/' . $igreja->logo) }}" class="w-full h-full object-contain p-2">
                @else
                    <div class="text-slate-300 text-center">
                        <ion-icon name="image-outline" class="text-4xl"></ion-icon>
                        <p class="text-[9px] font-black uppercase tracking-tighter">Sem Logo</p>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="flex-1 space-y-2 text-center md:text-left">
            <label for="logo" class="text-xxs font-black uppercase tracking-widest text-slate-400">Logotipo Institucional</label>
            <input type="file" name="logo" id="logo" accept="image/*" 
                class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xxs file:font-black file:uppercase file:bg-sky-600 file:text-white hover:file:bg-sky-700 transition-all cursor-pointer">
            <p class="text-[10px] text-slate-400 font-medium italic">Recomendado: PNG fundo transparente (512x512px)</p>
            @error('logo') <p class="text-xxs font-bold text-rose-500 uppercase mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="md:col-span-2 space-y-1">
        <label for="nome" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">Nome de Exibição / Nome Fantasia</label>
        <input type="text" name="nome" id="nome" value="{{ old('nome', $igreja->nome ?? '') }}" 
            class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all">
        @error('nome') <p class="text-xxs font-bold text-rose-500 uppercase mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-1">
        <label for="razao_social" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">Razão Social</label>
        <input type="text" name="razao_social" id="razao_social" value="{{ old('razao_social', $igreja->razao_social ?? '') }}" 
            class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all">
    </div>

    <div class="space-y-1">
        <label for="cnpj" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">CNPJ</label>
        <input type="text" name="cnpj" id="cnpj" value="{{ old('cnpj', $igreja->cnpj ?? '') }}" 
            class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all {{ isset($igreja) ? 'bg-slate-100 cursor-not-allowed text-slate-400' : 'bg-white' }}"
            {{ isset($igreja) ? 'readonly' : '' }}>
        @error('cnpj') <p class="text-xxs font-bold text-rose-500 uppercase mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-1">
        <label for="telefone_fixo" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">Telefone de Contato</label>
        <input type="text" name="telefone" id="telefone_fixo" value="{{ old('telefone', $igreja->telefone ?? '') }}" 
            class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div class="space-y-1">
            <label for="tipo" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">Classificação</label>
            <select name="tipo" id="tipo" class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-xs font-bold text-slate-700 shadow-sm focus:ring-4 focus:ring-sky-500/10 transition-all cursor-pointer">
                <option value="" disabled selected>Tipo...</option>
                @foreach (App\Enums\TipoIgreja::cases() as $tipo)
                    <option value="{{ $tipo->value }}" {{ old('tipo', $igreja->tipo ?? '') == $tipo->value ? 'selected' : '' }}>
                        {{ $tipo->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="space-y-1">
            <label for="ativo" class="text-xxs font-black uppercase tracking-widest text-slate-400 ml-1">Status</label>
            <select name="ativo" id="ativo" class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-xs font-bold text-slate-700 shadow-sm focus:ring-4 focus:ring-sky-500/10 transition-all cursor-pointer">
                <option value="1" {{ old('ativo', $igreja->ativo ?? '1') == '1' ? 'selected' : '' }}>Ativo</option>
                <option value="0" {{ old('ativo', $igreja->ativo ?? '') == '0' ? 'selected' : '' }}>Inativo</option>
            </select>
        </div>
    </div>

    <!-- Endereço -->
    <fieldset class="md:col-span-2 p-8 bg-sky-50/40 rounded-[2.5rem] border border-sky-100 mt-6 relative overflow-hidden">
        <div class="absolute -right-4 -top-4 text-sky-100/50 text-7xl">
            <ion-icon name="location-outline"></ion-icon>
        </div>
        
        <legend class="px-4 text-xxs font-black text-sky-500 uppercase tracking-[0.3em] mb-6 flex items-center gap-2">
            Localização e Logística
        </legend>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative z-10">
            <div class="space-y-1">
                <label for="cep" class="text-[10px] font-black uppercase text-sky-400 ml-1">CEP</label>
                <input type="text" name="endereco[cep]" id="cep" value="{{ old('endereco.cep', $igreja->endereco->cep ?? '') }}"
                    class="w-full rounded-xl border-sky-100 bg-white px-4 py-2 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-sky-500/20 transition-all">
            </div>

            <div class="md:col-span-2 space-y-1">
                <label for="logradouro" class="text-[10px] font-black uppercase text-sky-400 ml-1">Logradouro / Rua</label>
                <input type="text" name="endereco[logradouro]" id="logradouro" value="{{ old('endereco.logradouro', $igreja->endereco->logradouro ?? '') }}"
                    class="w-full rounded-xl border-sky-100 bg-white px-4 py-2 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-sky-500/20 transition-all">
            </div>

            <div class="space-y-1">
                <label for="numero" class="text-[10px] font-black uppercase text-sky-400 ml-1">Número</label>
                <input type="text" name="endereco[numero]" id="numero" value="{{ old('endereco.numero', $igreja->endereco->numero ?? '') }}"
                    class="w-full rounded-xl border-sky-100 bg-white px-4 py-2 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-sky-500/20 transition-all">
            </div>

            <div class="space-y-1">
                <label for="complemento" class="text-[10px] font-black uppercase text-sky-400 ml-1">Complemento</label>
                <input type="text" name="endereco[complemento]" id="complemento" value="{{ old('endereco.complemento', $igreja->endereco->complemento ?? '') }}"
                    class="w-full rounded-xl border-sky-100 bg-white px-4 py-2 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-sky-500/20 transition-all">
            </div>

            <div class="space-y-1">
                <label for="bairro" class="text-[10px] font-black uppercase text-sky-400 ml-1">Bairro</label>
                <input type="text" name="endereco[bairro]" id="bairro" value="{{ old('endereco.bairro', $igreja->endereco->bairro ?? '') }}"
                    class="w-full rounded-xl border-sky-100 bg-white px-4 py-2 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-sky-500/20 transition-all">
            </div>

            <div class="space-y-1">
                <label for="cidade" class="text-[10px] font-black uppercase text-sky-400 ml-1">Cidade</label>
                <input type="text" name="endereco[cidade]" id="cidade" value="{{ old('endereco.cidade', $igreja->endereco->cidade ?? '') }}"
                    class="w-full rounded-xl border-sky-100 bg-white px-4 py-2 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-sky-500/20 transition-all">
            </div>

            <div class="space-y-1">
                <label for="estado" class="text-[10px] font-black uppercase text-sky-400 ml-1">UF</label>
                <select name="endereco[estado]" id="estado"
                    class="w-full rounded-xl border-sky-100 bg-white px-4 py-2 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-sky-500/20 transition-all cursor-pointer">
                    <option value="">UF</option>
                    @foreach(\App\Enums\EstadoUf::cases() as $estado)
                        <option value="{{ $estado->value }}" {{ old('endereco.estado', $igreja->endereco->estado ?? '') == $estado->value ? 'selected' : '' }}>
                            {{ $estado->value }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </fieldset>
</div>