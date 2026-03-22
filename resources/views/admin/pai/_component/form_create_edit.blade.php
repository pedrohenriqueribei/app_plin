<div class="space-y-10">
    
    <div class="bg-white rounded-[2rem] border border-slate-100 p-3 shadow-sm transition-all hover:shadow-md">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-50 pb-6">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                <ion-icon name="person-outline"></ion-icon>
            </div>
            <div>
                <h2 class="text-xl font-black text-slate-800 tracking-tight">Dados do pai</h2>
                <p class="text-[10px] text-slate-400 uppercase tracking-[0.2em] font-bold">Informações básicas e foto de perfil</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-6 gap-10">
            <div class="md:col-span-2">
                <div class="relative group mx-auto w-48 h-48">
                    <div class="w-full h-full rounded-[2.5rem] overflow-hidden border-4 border-white shadow-2xl bg-slate-50 relative">
                        @if(isset($pai) && $pai->foto)
                            <img src="{{ asset('storage/' . $pai->foto) }}" id="preview_pai" class="w-full h-full object-cover">
                        @else
                            <div id="placeholder_pai" class="w-full h-full flex items-center justify-center text-slate-200 bg-slate-50">
                                <ion-icon name="camera-outline" class="text-6xl"></ion-icon>
                            </div>
                        @endif
                        <img id="img_preview_pai" class="hidden w-full h-full object-cover rounded-[2.5rem]">
                        
                        <label for="foto_pai" class="absolute inset-0 bg-indigo-600/60 opacity-0 group-hover:opacity-100 transition-all duration-300 flex flex-col items-center justify-center text-white cursor-pointer backdrop-blur-sm">
                            <ion-icon name="cloud-upload-outline" class="text-3xl mb-2"></ion-icon>
                            <span class="text-[10px] font-black uppercase tracking-widest">Alterar Foto</span>
                        </label>
                    </div>
                    <input type="file" name="foto" id="foto_pai" accept="image/*" class="hidden" onchange="previewPai(event)">
                </div>
                @error('foto') <p class="text-[10px] text-red-500 mt-4 text-center font-bold uppercase tracking-tighter">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="nome" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Nome Completo</label>
                    <input type="text" name="nome" id="nome" value="{{ $pai->nome ?? old('nome') }}" 
                        class="w-full rounded-2xl border-slate-200 bg-slate-50/50 p-4 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 transition-all font-medium text-slate-700 shadow-sm" placeholder="Ex: João da Silva">
                    @error('nome') <span class="text-[10px] text-red-500 mt-1 font-bold uppercase">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="telefone" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Telefone / WhatsApp</label>
                    <input type="text" name="telefone" id="telefone" value="{{ $pai->telefone ?? old('telefone') }}" 
                        class="w-full rounded-2xl border-slate-200 bg-slate-50/50 p-4 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 transition-all font-medium text-slate-700 shadow-sm" placeholder="(00) 00000-0000">
                </div>

                <div>
                    <label for="data_nasc" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Data de Nascimento</label>
                    <input type="date" name="data_nasc" id="data_nasc" value="{{ $pai->data_nasc ?? old('data_nasc') }}" 
                        class="w-full rounded-2xl border-slate-200 bg-slate-50/50 p-4 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 transition-all font-medium text-slate-700 shadow-sm">
                </div>

                <div class="md:col-span-2">
                    <label for="email" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">E-mail de Acesso</label>
                    <input type="email" name="email" id="email" value="{{ $pai->email ?? old('email') }}" 
                        class="w-full rounded-2xl border-slate-200 bg-slate-50/50 p-4 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 transition-all font-medium text-slate-700 shadow-sm">
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] border border-slate-100 p-3 shadow-sm">
        <div class="flex items-center gap-4 mb-8 border-b border-slate-50 pb-6">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl">
                <ion-icon name="location-outline"></ion-icon>
            </div>
            <div>
                <h2 class="text-xl font-black text-slate-800 tracking-tight">Endereço Residencial</h2>
                <p class="text-[10px] text-slate-400 uppercase tracking-[0.2em] font-bold">Onde a família reside</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="md:col-span-1">
                <label for="cep" class="block text-xs font-black text-gray-400 uppercase mb-1">CEP</label>
                <input type="text" name="endereco[cep]" id="cep" value="{{ old('endereco.cep', $pai->endereco->cep ?? '') }}"
                    class="w-full rounded-2xl border-slate-200 bg-emerald-50/10 p-4 focus:ring-4 focus:ring-emerald-50 focus:border-emerald-500 transition-all font-medium">
            </div>

            <div class="md:col-span-3">
                <label for="logradouro" class="block text-xs font-black text-gray-400 uppercase mb-1">Logradouro</label>
                <input type="text" name="endereco[logradouro]" id="logradouro" value="{{ old('endereco.logradouro', $pai->endereco->logradouro ?? '') }}"
                    class="w-full rounded-2xl border-slate-200 bg-emerald-50/10 p-4 focus:ring-4 focus:ring-emerald-50 focus:border-emerald-500 transition-all font-medium">
            </div>
            
            <div class="md:col-span-1">
                <label for="numero" class="block text-xs font-black text-gray-400 uppercase mb-1">Número</label>
                <input type="text" name="endereco[numero]" id="numero" value="{{ old('endereco.numero', $pai->endereco->numero ?? '') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="md:col-span-1">
                <label for="complemento" class="block text-xs font-black text-gray-400 uppercase mb-1">Complemento</label>
                <input type="text" name="endereco[complemento]" id="complemento" value="{{ old('endereco.complemento', $pai->endereco->complemento ?? '') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="md:col-span-2">
                <label for="bairro" class="block text-xs font-black text-gray-400 uppercase mb-1">Bairro</label>
                <input type="text" name="endereco[bairro]" id="bairro" value="{{ old('endereco.bairro', $pai->endereco->bairro ?? '') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="md:col-span-2">
                <label for="cidade" class="block text-xs font-black text-gray-400 uppercase mb-1">Cidade</label>
                <input type="text" name="endereco[cidade]" id="cidade" value="{{ old('endereco.cidade', $pai->endereco->cidade ?? '') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label for="estado" class="block text-xs font-black text-gray-400 uppercase mb-1">UF</label>
                <select name="endereco[estado]" id="estado" class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Selecione</option>
                    @foreach(\App\Enums\EstadoUf::cases() as $estado)
                        <option value="{{ $estado->value }}" {{ old('endereco.estado', $pai->endereco->estado ?? '') == $estado->value ? 'selected' : '' }}>
                            {{ $estado->value }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="pais" class="block text-xs font-black text-gray-400 uppercase mb-1">País</label>
                <input type="text" name="endereco[pais]" id="pais" value="{{ old('endereco.pais', $pai->endereco->pais ?? 'Brasil') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>
    </div>

    <div class="bg-slate-900 rounded-[2.5rem] p-10 shadow-2xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 rounded-full -mr-16 -mt-16 blur-3xl"></div>
        
        <div class="flex items-center gap-4 mb-8 pb-6 border-b border-slate-800">
            <div class="w-12 h-12 bg-amber-500/20 text-amber-500 rounded-2xl flex items-center justify-center text-2xl shadow-lg">
                <ion-icon name="key-outline"></ion-icon>
            </div>
            <div>
                <h2 class="text-xl font-black text-white tracking-tight">Segurança da Conta</h2>
                <p class="text-[10px] text-slate-500 uppercase tracking-[0.2em] font-bold">Definição de nova senha de acesso</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label for="password" class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-3 ml-1">Nova Senha</label>
                <input type="password" name="password" id="password" autocomplete="new-password"
                    class="w-full rounded-2xl border-slate-700 bg-slate-800 text-white p-4 focus:ring-4 focus:ring-amber-500/20 focus:border-amber-500 transition-all placeholder:text-slate-600" placeholder="••••••••">
                @error('password') <p class="mt-2 text-[10px] text-amber-500 font-bold italic uppercase tracking-tighter">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-3 ml-1">Confirmar Senha</label>
                <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                    class="w-full rounded-2xl border-slate-700 bg-slate-800 text-white p-4 focus:ring-4 focus:ring-amber-500/20 focus:border-amber-500 transition-all placeholder:text-slate-600" placeholder="••••••••">
            </div>
        </div>
        
        <div class="mt-6 flex items-center gap-2 bg-amber-500/5 p-4 rounded-xl border border-amber-500/10">
            <ion-icon name="alert-circle-outline" class="text-amber-500 text-lg"></ion-icon>
            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">Dica: Use pelo menos 8 caracteres com letras e números.</p>
        </div>
    </div>
</div>


@section('scripts')
<script>
    function previewPai(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('img_preview_pai');
            var placeholder = document.getElementById('placeholder_pai');
            var currentPreview = document.getElementById('preview_pai');
            
            if(currentPreview) currentPreview.classList.add('hidden');
            if(placeholder) placeholder.classList.add('hidden');
            
            output.src = reader.result;
            output.classList.remove('hidden');
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection