@php
    use App\Enums\Sexo;
    // Garantimos que pegamos apenas o 'value' (string/char) do Enum
    $sexoSelecionado = old('sexo', $coordenador->sexo instanceof Sexo ? $coordenador->sexo->value : $coordenador->sexo);
@endphp

<div class="space-y-10">
    
    {{-- Seção 1: Foto e Nome --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <div class="flex flex-col items-center gap-4">
            <div class="relative group">
                <div class="w-40 h-40 rounded-[2.5rem] overflow-hidden border-4 border-slate-50 shadow-inner bg-slate-100">
                    <img id="preview" src="{{ $coordenador->foto ? asset('storage/' . $coordenador->foto) : asset('img/default-user.png') }}" 
                         class="w-full h-full object-cover transition-transform group-hover:scale-110">
                </div>
                <label for="foto" class="absolute -bottom-2 -right-2 w-12 h-12 bg-amber-400 rounded-2xl flex items-center justify-center text-white cursor-pointer shadow-lg hover:bg-amber-500 transition-all">
                    <ion-icon name="camera" class="text-xl"></ion-icon>
                    <input type="file" name="foto" id="foto" class="hidden" accept="image/*" onchange="previewImage(event)">
                </label>
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Foto de Perfil</p>
            @error('foto') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Nome Completo</label>
                <input type="text" name="nome" value="{{ old('nome', $coordenador->nome) }}" 
                       class="w-full bg-slate-50 border-none rounded-2xl p-4 font-bold text-slate-700 focus:ring-4 focus:ring-violet-100 transition-all">
                @error('nome') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700 uppercase tracking-wide">E-mail Institucional</label>
                <input type="email" name="email" value="{{ old('email', $coordenador->email) }}" 
                       class="w-full bg-slate-50 border-none rounded-2xl p-4 font-bold text-slate-700 focus:ring-4 focus:ring-violet-100 transition-all">
            @error('email') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    {{-- Seção 2: Dados Pessoais --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- TELEFONE -->
        <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Telefone / WhatsApp</label>
            <input type="text" name="telefone" value="{{ old('telefone', $coordenador->telefone) }}" 
                   class="w-full bg-slate-50 border-none rounded-2xl p-4 font-bold text-slate-700 focus:ring-4 focus:ring-violet-100 transition-all">
            @error('telefone') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
        </div>

        <!--DATA DE NASCIMENTO -->
        <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Nascimento</label>
            <input type="date" name="dt_nasc" 
                value="{{ old('dt_nasc', $coordenador->dt_nasc ? \Carbon\Carbon::parse($coordenador->dt_nasc)->format('Y-m-d') : '') }}" 
                class="w-full bg-slate-50 border-none rounded-2xl p-4 font-bold text-slate-700 focus:ring-4 focus:ring-violet-100 transition-all">
            @error('dt_nasc') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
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
    </div>

    {{-- Seção 3: Ministério --}}
    <div class="bg-slate-50/50 p-6 rounded-[2rem] border border-slate-100 space-y-6">
        <div class="flex items-center gap-2 mb-2">
            <ion-icon name="business-outline" class="text-violet-500"></ion-icon>
            <h3 class="text-xs font-black uppercase tracking-widest text-slate-600">Dados do Ministério</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Igreja (Sede)</label>
                <input type="text" value="{{ $coordenador->igreja->nome ?? 'Não vinculada' }}" readonly 
                       class="w-full bg-white border-none rounded-2xl p-4 font-bold text-slate-400 cursor-not-allowed">
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Data de Entrada</label>
                <input type="date" name="dt_entrada" 
                    value="{{ old('dt_entrada', $coordenador->dt_entrada ? \Carbon\Carbon::parse($coordenador->dt_entrada)->format('Y-m-d') : '') }}" 
                    class="w-full bg-slate-50 border-none rounded-2xl p-4 font-bold text-slate-700 focus:ring-4 focus:ring-violet-100 transition-all">
                @error('dt_entrada') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Data de Saída</label>
                <input type="date" name="dt_saida" 
                    value="{{ old('dt_saida', $coordenador->dt_saida ? \Carbon\Carbon::parse($coordenador->dt_saida)->format('Y-m-d') : '') }}" 
                    class="w-full bg-slate-50 border-none rounded-2xl p-4 font-bold text-slate-700 focus:ring-4 focus:ring-violet-100 transition-all">
                @error('dt_saida') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>
</div>

{{-- JS para Preview de Imagem Instantâneo --}}
@section('scripts')
<script>
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('preview');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection