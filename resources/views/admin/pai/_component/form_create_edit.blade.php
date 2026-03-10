<div class="space-y-8">
    
    <!--  -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <div class="flex items-center gap-3 mb-6 border-b border-gray-50 pb-4">
            <div class="p-2 bg-blue-50 text-blue-600 rounded-lg text-xl">
                <ion-icon name="person-outline"></ion-icon>
            </div>
            <h2 class="text-lg font-bold text-slate-800 font-[Poppins]">Dados Pessoais</h2>
        </div>

        <!-- FOTO -->
        <div class="grid grid-cols-1 md:grid-cols-6 gap-6">
            <div class="md:col-span-2 flex flex-col items-center justify-center bg-gray-50 rounded-2xl p-4 border border-dashed border-gray-200">
                <div class="relative group w-32 h-32 mb-4">
                    <div class="w-full h-full rounded-full overflow-hidden border-4 border-white shadow-md bg-white">
                        @if(isset($pai) && $pai->foto)
                            <img src="{{ asset('storage/' . $pai->foto) }}" id="preview_pai" class="w-full h-full object-cover">
                        @else
                            <div id="placeholder_pai" class="w-full h-full flex items-center justify-center text-gray-300">
                                <ion-icon name="person-circle-outline" class="text-6xl"></ion-icon>
                            </div>
                        @endif
                        <img id="img_preview_pai" class="hidden w-full h-full object-cover rounded-full">
                    </div>
                </div>
                <input type="file" name="foto" id="foto_pai" accept="image/*" class="hidden" onchange="previewPai(event)">
                <label for="foto_pai" class="cursor-pointer text-[10px] font-bold bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm hover:bg-gray-50 transition-all uppercase tracking-wider text-slate-600">
                    Alterar Foto
                </label>
                @error('foto') <span class="text-xs text-red-500 mt-2">{{ $message }}</span> @enderror
            </div>

            <!-- NOME COMPLETO -->
            <div class="md:col-span-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="nome" class="block text-xs font-black text-gray-400 uppercase mb-1">Nome Completo</label>
                    <input type="text" name="nome" id="nome" value="{{ $pai->nome ?? old('nome') }}" 
                        class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('nome') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
                </div>

                <!-- TELEFONE -->
                <div>
                    <label for="telefone" class="block text-xs font-black text-gray-400 uppercase mb-1">Telefone/WhatsApp</label>
                    <input type="text" name="telefone" id="telefone" value="{{ $pai->telefone ?? old('telefone') }}" 
                        class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="(00) 00000-0000">
                    @error('telefone') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
                </div>

                <!-- DATA DE NASCIMENTO -->
                <div>
                    <label for="data_nasc" class="block text-xs font-black text-gray-400 uppercase mb-1">Data de Nascimento</label>
                    <input type="date" name="data_nasc" id="data_nasc" value="{{ $pai->data_nasc ?? old('data_nasc') }}" 
                        class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- E-MAIL -->
                <div class="md:col-span-2">
                    <label for="email" class="block text-xs font-black text-gray-400 uppercase mb-1">E-mail</label>
                    <input type="email" name="email" id="email" value="{{ $pai->email ?? old('email') }}" 
                        class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- ESTADO CIVIL -->
                <div>
                    <label for="estado_civil" class="block text-xs font-black text-gray-400 uppercase mb-1">Estado Civil</label>
                    <select name="estado_civil" id="estado_civil" class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="" disabled>Selecione</option>
                        @foreach(App\Enums\EstadoCivil::cases() as $estado_civil)
                            <option value="{{ $estado_civil->value }}" {{ old('estado_civil', $pai->estado_civil ?? '') == $estado_civil->value ? 'selected' : '' }}> 
                                {{ $estado_civil->label() }} 
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- ENDEREÇO -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <div class="flex items-center gap-3 mb-6 border-b border-gray-50 pb-4">
            <div class="p-2 bg-emerald-50 text-emerald-600 rounded-lg text-xl">
                <ion-icon name="location-outline"></ion-icon>
            </div>
            <h2 class="text-lg font-bold text-slate-800 font-[Poppins]">Endereço</h2>
        </div>

        <!-- CEP -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-1">
                <label for="cep" class="block text-xs font-black text-gray-400 uppercase mb-1">CEP</label>
                <input type="text" name="endereco[cep]" id="cep" value="{{ old('endereco.cep', $pai->endereco->cep ?? '') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <!-- LOGRADOURO -->
            <div class="md:col-span-3">
                <label for="logradouro" class="block text-xs font-black text-gray-400 uppercase mb-1">Logradouro</label>
                <input type="text" name="endereco[logradouro]" id="logradouro" value="{{ old('endereco.logradouro', $pai->endereco->logradouro ?? '') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <!-- NÚMERO -->
            <div class="md:col-span-1">
                <label for="numero" class="block text-xs font-black text-gray-400 uppercase mb-1">Número</label>
                <input type="text" name="endereco[numero]" id="numero" value="{{ old('endereco.numero', $pai->endereco->numero ?? '') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <!-- COMPLEMENTO -->
            <div class="md:col-span-1">
                <label for="complemento" class="block text-xs font-black text-gray-400 uppercase mb-1">Complemento</label>
                <input type="text" name="endereco[complemento]" id="complemento" value="{{ old('endereco.complemento', $pai->endereco->complemento ?? '') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <!-- BAIRRO -->
            <div class="md:col-span-2">
                <label for="bairro" class="block text-xs font-black text-gray-400 uppercase mb-1">Bairro</label>
                <input type="text" name="endereco[bairro]" id="bairro" value="{{ old('endereco.bairro', $pai->endereco->bairro ?? '') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <!-- CIDADE -->
            <div class="md:col-span-2">
                <label for="cidade" class="block text-xs font-black text-gray-400 uppercase mb-1">Cidade</label>
                <input type="text" name="endereco[cidade]" id="cidade" value="{{ old('endereco.cidade', $pai->endereco->cidade ?? '') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>

            <!-- UNIDADE DA FEDERAÇÃO -->
            <div>
                <label for="estado" class="block text-xs font-black text-gray-400 uppercase mb-1">UF</label>
                <select name="endereco[estado]" id="estado" class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">Selecione</option>
                    @foreach(\App\Enums\EstadoUf::cases() as $estado)
                        <option value="{{ $estado->value }}" {{ old('endereco.estado', $pai->endereco->estado ?? '') == $estado->value ? 'selected' : '' }}>
                            {{ $estado->value }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- PAIS -->
            <div>
                <label for="pais" class="block text-xs font-black text-gray-400 uppercase mb-1">País</label>
                <input type="text" name="endereco[pais]" id="pais" value="{{ old('endereco.pais', $pai->endereco->pais ?? 'Brasil') }}"
                    class="w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>
        </div>
    </div>

    <!-- SENHA -->
    <div class="bg-gray-200 rounded-2xl p-6 shadow-lg shadow-gray-200">
        <div class="flex items-center gap-3 mb-6 border-b border-gray-200 pb-4 text-gray-700">
            <div class="p-2 bg-amber-500/20 text-amber-500 rounded-lg text-xl">
                <ion-icon name="key-outline"></ion-icon>
            </div>
            <div>
                <h2 class="text-lg font-bold font-[Poppins]">Alterar Senha</h2>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest">Preencha apenas se desejar mudar a atual</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="password" class="block text-xs font-black text-gray-600 uppercase mb-1 ">Nova Senha</label>
                <input type="password" name="password" id="password" autocomplete="new-password"
                    class="w-full rounded-xl border-gray-400 bg-gray-300 text-gray-600 shadow-sm focus:ring-amber-500 focus:border-amber-500">
                @error('password') <p class="mt-2 text-xs text-amber-500 font-medium italic">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-black text-gray-600 uppercase mb-1 ">Confirmar Senha</label>
                <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                    class="w-full rounded-xl border-gray-400 bg-gray-300 text-gray-600 shadow-sm focus:ring-amber-500 focus:border-amber-500">
            </div>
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