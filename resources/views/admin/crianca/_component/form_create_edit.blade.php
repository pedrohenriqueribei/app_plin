@php
    use App\Enums\Sexo;
    $sexoSelecionado = old('sexo', $crianca->sexo ?? '');
@endphp

<div class="grid grid-cols-1 md:grid-cols-6 gap-6">
    
    <div class="md:col-span-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label for="nome" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Nome Completo</label>
            <input type="text" name="nome" id="nome" 
                value="{{ old('nome', $crianca->nome ?? '') }}"
                {{ isset($crianca) ? 'readonly' : '' }}
                class="block w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 {{ isset($crianca) ? 'bg-gray-50 text-gray-500 cursor-not-allowed' : '' }}"
                placeholder="Ex: João Silva">
            @error('nome') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="data_nasc" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Data de Nascimento</label>
            <input type="date" name="data_nasc" id="data_nasc" 
                value="{{ old('data_nasc', isset($crianca) ? $crianca->data_nasc?->format('Y-m-d') : '') }}"
                class="block w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
            @error('data_nasc') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="sexo" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Sexo</label>
            <select name="sexo" id="sexo" class="block w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Selecione</option>
                @foreach (Sexo::cases() as $sexo)
                    <option value="{{ $sexo->value }}" 
                        {{ old('sexo', $crianca->sexo_value ?? '') == $sexo->value ? 'selected' : '' }}>
                        {{ $sexo->label() }}
                    </option>

                @endforeach
            </select>
            @error('sexo') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="membro" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Vínculo com a Igreja</label>
            <select name="membro" id="membro" class="block w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
                <option value="" selected disabled>Selecione</option>
                <option value="1" {{ ($crianca->membro ?? old('membro')) == '1' ? 'selected' : '' }}>Membro da Família</option>
                <option value="0" {{ ($crianca->membro ?? old('membro')) == '0' ? 'selected' : '' }}>Visitante</option>
            </select>
        </div>

        <div>
            <label for="pne" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Necessidades Especiais?</label>
            <select name="pne" id="pne" class="block w-full rounded-xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Selecione</option>
                <option value="0" {{ ($crianca->pne ?? old('pne')) == '0' ? 'selected' : '' }}>Não</option>
                <option value="1" {{ ($crianca->pne ?? old('pne')) == '1' ? 'selected' : '' }}>Sim (PNE)</option>
            </select>
            @error('pne') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="md:col-span-2 flex flex-col items-center justify-start bg-gray-50 p-4 rounded-3xl border border-dashed border-gray-200">
        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Foto de Identificação</label>
        
        <div class="relative group">
            <div class="w-32 h-32 rounded-3xl overflow-hidden bg-white shadow-inner border-4 border-white">
                @if(isset($crianca) && $crianca->foto)
                    <img src="{{ asset('storage/' . $crianca->foto) }}" class="w-full h-full object-cover" id="preview">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300" id="placeholder">
                        <ion-icon name="camera-outline" class="text-4xl"></ion-icon>
                    </div>
                @endif
                <img id="img_preview" class="hidden w-full h-full object-cover">
            </div>
        </div>

        <div class="mt-4 w-full">
            <input type="file" name="foto" id="foto" accept="image/*" class="hidden" onchange="previewImage(event)">
            <label for="foto" class="cursor-pointer block w-full text-center py-2 px-4 rounded-xl bg-white border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-100 transition-all">
                ALTERAR FOTO
            </label>
        </div>
        @error('foto') <span class="text-[10px] text-red-500 mt-2 font-medium">{{ $message }}</span> @enderror
    </div>

    <div class="md:col-span-6 pt-4">
        <div class="flex items-center gap-4">
            <span class="text-xs font-black text-rose-500 uppercase tracking-[0.2em] whitespace-nowrap italic">Informações de Saúde & Cuidados</span>
            <div class="h-[1px] bg-rose-100 w-full"></div>
        </div>
    </div>

    <div class="md:col-span-3">
        <label for="alergias" class="flex items-center gap-2 text-xs font-black text-gray-400 uppercase tracking-widest mb-1">
            <ion-icon name="alert-circle-outline" class="text-rose-500 text-sm"></ion-icon> Alergias
        </label>
        <textarea name="alergias" id="alergias" rows="2" 
            placeholder="Ex: Picada de inseto, Corantes, Amendoim..."
            class="block w-full rounded-xl border-gray-200 shadow-sm focus:ring-rose-500 focus:border-rose-500 text-sm italic">{{ $crianca->alergias ?? old('alergias') }}</textarea>
    </div>

    <div class="md:col-span-3">
        <label for="restricao_alimentar" class="flex items-center gap-2 text-xs font-black text-gray-400 uppercase tracking-widest mb-1">
            <ion-icon name="fast-food-outline" class="text-orange-500 text-sm"></ion-icon> Restrição Alimentar
        </label>
        <textarea name="restricao_alimentar" id="restricao_alimentar" rows="2"
            placeholder="Ex: Intolerância a lactose, Glúten..."
            class="block w-full rounded-xl border-gray-200 shadow-sm focus:ring-orange-500 focus:border-orange-500 text-sm italic">{{ $crianca->restricao_alimentar ?? old('restricao_alimentar') }}</textarea>
    </div>

    <div class="md:col-span-6">
        <label for="medicamentos" class="flex items-center gap-2 text-xs font-black text-gray-400 uppercase tracking-widest mb-1">
            <ion-icon name="medkit-outline" class="text-blue-500 text-sm"></ion-icon> Medicamentos em uso / Recomendações
        </label>
        <textarea name="medicamentos" id="medicamentos" rows="2"
            placeholder="Informe se a criança precisa tomar algum remédio específico durante a atividade"
            class="block w-full rounded-xl border-gray-200 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm italic">{{ $crianca->medicamentos ?? old('medicamentos') }}</textarea>
    </div>

    

    <div class="md:col-span-6 pt-6">
        <div class="flex items-center gap-4">
            <span class="text-xs font-black text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap italic">Termos Legais e Segurança</span>
            <div class="h-[1px] bg-slate-100 w-full"></div>
        </div>
    </div>

    <div class="md:col-span-6 space-y-4">
    
        <div class="md:col-span-6">
            <div class="relative flex items-start p-4 rounded-2xl bg-emerald-50/50 border border-emerald-100 hover:bg-emerald-50 transition-colors cursor-pointer">
                <div class="flex items-center h-5">
                    <input id="autoriza_imagem" name="autoriza_imagem" type="checkbox" value="1"
                        {{ (old('autoriza_imagem', $crianca->autoriza_imagem ?? false)) ? 'checked' : '' }}
                        class="focus:ring-emerald-500 h-5 w-5 text-emerald-600 border-gray-300 rounded-lg transition-all cursor-pointer">
                </div>
                <div class="ml-4 text-sm">
                    <label for="autoriza_imagem" class="font-bold text-gray-800 cursor-pointer flex items-center gap-2">
                        <ion-icon name="videocam-outline" class="text-emerald-500 text-lg"></ion-icon>
                        Autorização de Uso de Imagem
                    </label>
                    <p id="autoriza_imagem-description" class="text-gray-500 text-xs mt-1 leading-relaxed">
                        Eu, na qualidade de responsável legal, **autorizo** a igreja a utilizar fotos e vídeos em que a criança apareça, exclusivamente para fins de divulgação de atividades ministeriais em redes sociais, site institucional e materiais impressos da comunidade.
                    </p>
                </div>
            </div>
            @error('autoriza_imagem') <span class="text-[10px] text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
        </div>

        <div class="relative flex items-start p-4 rounded-2xl bg-emerald-50/30 border border-emerald-100 hover:bg-emerald-50 transition-colors">
            <div class="flex items-center h-5">
                <input id="termo_responsabilidade" name="termo_responsabilidade" type="checkbox" value="1" required
                    {{ old('termo_responsabilidade', $crianca->termo_responsabilidade ?? false) ? 'checked' : '' }}
                    class="focus:ring-emerald-500 h-5 w-5 text-emerald-600 border-gray-300 rounded-lg cursor-pointer">
            </div>
            <div class="ml-4 text-sm">
                <label for="termo_responsabilidade" class="font-bold text-slate-800 cursor-pointer flex items-center gap-2">
                    <ion-icon name="shield-checkmark-outline" class="text-emerald-500 text-lg"></ion-icon>
                    Termo de Responsabilidade e Segurança <span class="text-rose-500">*</span>
                </label>
                <div class="text-slate-500 text-[11px] mt-1 leading-relaxed space-y-1">
                    <p>• Comprometo-me a realizar o <strong>check-in</strong> e <strong>check-out</strong> presencialmente.</p>
                    <p>• Declaro que a criança só será retirada por mim ou por pessoa devidamente autorizada via sistema/pulseira.</p>
                    <p>• Em caso de emergência ou sintomas de doenças infectocontagiosas, concordo em ser acionado imediatamente.</p>
                </div>
            </div>
        </div>
        @error('termo_responsabilidade') <span class="text-[10px] text-red-500 mt-1 font-medium italic">Você precisa aceitar os termos de segurança para continuar.</span> @enderror
    </div>
</div>

@section('scripts')
<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('img_preview');
            var placeholder = document.getElementById('placeholder');
            var currentPreview = document.getElementById('preview');
            
            if(currentPreview) currentPreview.classList.add('hidden');
            if(placeholder) placeholder.classList.add('hidden');
            
            output.src = reader.result;
            output.classList.remove('hidden');
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection