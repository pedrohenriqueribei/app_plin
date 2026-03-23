@php
    use App\Enums\Sexo;
    $sexoSelecionado = old('sexo', $crianca->sexo ?? '');
@endphp

<div class="grid grid-cols-1 lg:grid-cols-6 gap-8">
    
    <div class="lg:col-span-2 lg:order-last flex flex-col items-center">
        <div class="sticky top-10 w-full flex flex-col items-center bg-sky-50/50 p-6 rounded-[2.5rem] border border-sky-100 border-dashed">
            <label class="block text-[10px] font-black text-sky-600 uppercase tracking-[0.2em] mb-6">Foto de Perfil</label>
            
            <div class="relative group">
                <div class="w-40 h-40 rounded-[2.5rem] overflow-hidden bg-white shadow-xl ring-8 ring-white transition-transform duration-500 group-hover:scale-105">
                    @if(isset($crianca) && $crianca->foto)
                        <img src="{{ asset('storage/' . $crianca->foto) }}" class="w-full h-full object-cover" id="preview">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-sky-200 bg-sky-50" id="placeholder">
                            <ion-icon name="person" class="text-6xl"></ion-icon>
                        </div>
                    @endif
                    <img id="img_preview" class="hidden w-full h-full object-cover">
                </div>
                
                <label for="foto" class="absolute -bottom-2 -right-2 w-12 h-12 bg-sky-600 text-white rounded-2xl flex items-center justify-center shadow-lg cursor-pointer hover:bg-sky-700 transition-all active:scale-90">
                    <ion-icon name="camera" class="text-xl"></ion-icon>
                    <input type="file" name="foto" id="foto" accept="image/*" class="hidden" onchange="previewImage(event)">
                </label>
            </div>
            
            <p class="text-[10px] text-sky-400 mt-6 font-bold text-center leading-relaxed px-4">
                Dê preferência para fotos nítidas do rosto para facilitar o check-in.
            </p>
            @error('foto') <span class="text-[10px] text-red-500 mt-2 font-medium">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="lg:col-span-4 grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="md:col-span-2">
            <label for="nome" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Nome Completo</label>
            <input type="text" name="nome" id="nome" 
                value="{{ $crianca->nome ?? old('nome') }}" 
                {{ isset($crianca) ? 'readonly' : '' }}
                class="h-14 block w-full rounded-2xl border-gray-100 bg-gray-50/50 text-gray-500 shadow-sm focus:ring-sky-500 focus:border-sky-500 font-bold transition-all {{ isset($crianca) ? 'cursor-not-allowed' : '' }}"
                placeholder="Ex: João Silva">
        </div>

        <div>
            <label for="data_nasc" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Nascimento</label>
            <input type="date" name="data_nasc" id="data_nasc" 
                value="{{ $crianca->data_nasc ?? old('data_nasc') }}" 
                class="h-14 block w-full rounded-2xl border-gray-100 shadow-sm focus:ring-sky-500 focus:border-sky-500 font-medium">
        </div>

        <div>
            <label for="sexo" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Sexo</label>
            <select name="sexo" id="sexo" class="h-14 block w-full rounded-2xl border-gray-100 shadow-sm focus:ring-sky-500 focus:border-sky-500 font-medium">
                <option value="">Selecione</option>
                @foreach (Sexo::cases() as $sexo)
                    <option value="{{ $sexo->value }}" {{ $sexoSelecionado == $sexo->value ? 'selected' : '' }}>
                        {{ $sexo->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="membro" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Tipo de Vínculo</label>
            <select name="membro" id="membro" class="h-14 block w-full rounded-2xl border-gray-100 shadow-sm focus:ring-sky-500 focus:border-sky-500 font-medium">
                <option value="1" {{ ($crianca->membro ?? old('membro')) == '1' ? 'selected' : '' }}>Membro da Família</option>
                <option value="0" {{ ($crianca->membro ?? old('membro')) == '0' ? 'selected' : '' }}>Visitante</option>
            </select>
        </div>

        <div>
            <label for="pne" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Necessidade Especial</label>
            <select name="pne" id="pne" class="h-14 block w-full rounded-2xl border-gray-100 shadow-sm focus:ring-sky-500 focus:border-sky-500 font-medium">
                <option value="0" {{ ($crianca->pne ?? old('pne')) == '0' ? 'selected' : '' }}>Não</option>
                <option value="1" {{ ($crianca->pne ?? old('pne')) == '1' ? 'selected' : '' }}>Sim (PNE)</option>
            </select>
        </div>

        <div class="md:col-span-2 pt-6">
            <div class="flex items-center gap-4 mb-6">
                <span class="text-[11px] font-black text-rose-500 uppercase tracking-[0.2em] whitespace-nowrap">Saúde e Cuidados</span>
                <div class="h-[1px] bg-rose-100 w-full"></div>
            </div>
            
            <div class="space-y-6">
                <div>
                    <label for="alergias" class="flex items-center gap-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">
                        <ion-icon name="alert-circle" class="text-rose-500"></ion-icon> Alergias
                    </label>
                    <textarea name="alergias" id="alergias" rows="2" 
                        class="block w-full rounded-2xl border-gray-100 shadow-sm focus:ring-rose-500 focus:border-rose-500 text-sm font-medium italic p-4 bg-rose-50/20"
                        placeholder="Ex: Picada de inseto, Corantes...">{{ $crianca->alergias ?? old('alergias') }}</textarea>
                </div>

                <div>
                    <label for="restricao_alimentar" class="flex items-center gap-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">
                        <ion-icon name="fast-food" class="text-orange-500"></ion-icon> Restrição Alimentar
                    </label>
                    <textarea name="restricao_alimentar" id="restricao_alimentar" rows="2"
                        class="block w-full rounded-2xl border-gray-100 shadow-sm focus:ring-orange-500 focus:border-orange-500 text-sm font-medium italic p-4 bg-orange-50/20"
                        placeholder="Ex: Intolerância a lactose...">{{ $crianca->restricao_alimentar ?? old('restricao_alimentar') }}</textarea>
                </div>

                <div>
                    <label for="medicamentos" class="flex items-center gap-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">
                        <ion-icon name="medkit" class="text-blue-500"></ion-icon> Recomendações / Medicamentos
                    </label>
                    <textarea name="medicamentos" id="medicamentos" rows="2"
                        class="block w-full rounded-2xl border-gray-100 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm font-medium italic p-4 bg-blue-50/20"
                        placeholder="Informe se precisa de auxílio com remédios...">{{ $crianca->medicamentos ?? old('medicamentos') }}</textarea>
                </div>
            </div>
        </div>

        <div class="md:col-span-2 pt-8 space-y-4">
            <div class="relative flex items-start p-5 rounded-3xl bg-emerald-50/30 border border-emerald-100 hover:bg-emerald-50 transition-all cursor-pointer group">
                <div class="flex items-center h-6">
                    <input id="autoriza_imagem" name="autoriza_imagem" type="checkbox" value="1"
                        {{ (old('autoriza_imagem', $crianca->autoriza_imagem ?? false)) ? 'checked' : '' }}
                        class="h-6 w-6 text-emerald-600 border-gray-200 rounded-lg cursor-pointer focus:ring-emerald-500">
                </div>
                <div class="ml-4">
                    <label for="autoriza_imagem" class="font-bold text-gray-800 cursor-pointer flex items-center gap-2 text-sm">
                        Autorização de Imagem
                    </label>
                    <p class="text-gray-500 text-[11px] mt-1 leading-relaxed">Permite o uso de fotos em atividades ministeriais e redes sociais da igreja.</p>
                </div>
            </div>

            <div class="relative flex items-start p-5 rounded-3xl bg-sky-50/30 border border-sky-100 hover:bg-sky-50 transition-all">
                <div class="flex items-center h-6">
                    <input id="termo_responsabilidade" name="termo_responsabilidade" type="checkbox" value="1" required
                        {{ old('termo_responsabilidade', $crianca->termo_responsabilidade ?? false) ? 'checked' : '' }}
                        class="h-6 w-6 text-sky-600 border-gray-200 rounded-lg cursor-pointer focus:ring-sky-500">
                </div>
                <div class="ml-4">
                    <label for="termo_responsabilidade" class="font-bold text-gray-800 cursor-pointer flex items-center gap-2 text-sm">
                        Termos de Segurança <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-gray-500 text-[11px] mt-1 leading-relaxed italic">Check-in/out presencial e compromisso com normas de saúde.</p>
                </div>
            </div>
        </div>

    </div>
</div>