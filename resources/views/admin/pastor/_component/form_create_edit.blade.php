<div class="space-y-8">
    <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100">
        <div class="flex items-center gap-3 mb-8 border-b border-gray-50 pb-4">
            <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl">
                <ion-icon name="person-outline"></ion-icon>
            </div>
            <div>
                <h3 class="text-lg font-black text-gray-800 tracking-tight leading-none">Dados Pessoais</h3>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Identificação principal do pastor</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2 flex flex-col md:flex-row items-center gap-6 mb-4 bg-gray-50/50 p-6 rounded-3xl border border-dashed border-gray-200">
                <div class="relative group">
                    @if(isset($pastor) && $pastor->foto)
                        <img src="{{ asset('storage/' . $pastor->foto) }}" class="w-32 h-32 object-cover rounded-[2rem] shadow-lg border-4 border-white">
                    @else
                        <div class="w-32 h-32 bg-gray-200 rounded-[2rem] flex items-center justify-center text-gray-400 text-4xl">
                            <ion-icon name="image-outline"></ion-icon>
                        </div>
                    @endif
                    <div class="absolute -bottom-2 -right-2 bg-indigo-600 text-white p-2 rounded-xl shadow-lg">
                        <ion-icon name="camera-outline"></ion-icon>
                    </div>
                </div>
                
                <div class="flex-1 w-full">
                    <label for="foto" class="block text-[10px] font-black uppercase text-gray-400 mb-2 ml-1">Upload da Foto</label>
                    <input type="file" name="foto" id="foto" accept="image/*"
                        class="block w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 transition-all cursor-pointer">
                    @error('foto') <span class="text-rose-500 text-[10px] font-bold mt-1 ml-1 uppercase">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="md:col-span-2 space-y-1">
                <label for="nome" class="text-[10px] font-black uppercase text-gray-400 ml-1 tracking-widest">Nome Completo</label>
                <input type="text" name="nome" id="nome" value="{{ $pastor->nome ?? old('nome') }}" 
                    class="w-full rounded-2xl border-gray-100 bg-gray-50 px-4 py-3 text-sm font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm">
                @error('nome') <span class="text-rose-500 text-[10px] font-bold mt-1 ml-1 uppercase">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label for="email" class="text-[10px] font-black uppercase text-gray-400 ml-1 tracking-widest">E-mail Profissional</label>
                <input type="email" name="email" id="email" value="{{ $pastor->email ?? old('email') }}"
                    class="w-full rounded-2xl border-gray-100 bg-gray-50 px-4 py-3 text-sm font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm">
                @error('email') <span class="text-rose-500 text-[10px] font-bold mt-1 ml-1 uppercase">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label for="telefone" class="text-[10px] font-black uppercase text-gray-400 ml-1 tracking-widest">Telefone/WhatsApp</label>
                <input type="text" name="telefone" id="telefone" value="{{ $pastor->telefone ?? old('telefone') }}"
                    class="w-full rounded-2xl border-gray-100 bg-gray-50 px-4 py-3 text-sm font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm">
                @error('telefone') <span class="text-rose-500 text-[10px] font-bold mt-1 ml-1 uppercase">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100">
            <h3 class="text-xxs font-black uppercase text-gray-400 tracking-[0.3em] mb-6 flex items-center gap-2">
                <ion-icon name="id-card-outline" class="text-lg text-sky-500"></ion-icon> Perfil Civil
            </h3>
            
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[9px] font-black uppercase text-gray-400 ml-1">Data de Nasc.</label>
                        <input type="date" 
                            name="dt_nasc" 
                            id="dt_nasc" 
                            value="{{ old('dt_nasc', optional($pastor->dt_nasc)->format('Y-m-d')) }}"
                            class="w-full rounded-xl border-gray-100 bg-gray-50 text-xs font-bold focus:bg-white transition-all">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[9px] font-black uppercase text-gray-400 ml-1">Sexo</label>
                        <select name="sexo" class="w-full rounded-xl border-gray-100 bg-gray-50 text-xs font-bold focus:bg-white">
                            @foreach(App\Enums\Sexo::cases() as $sexo)
                                <option value="{{ $sexo->value }}" 
                                    {{ old('sexo', $pastor->sexo?->value ?? '') == $sexo->value ? 'selected' : '' }}>
                                    {{ $sexo->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-[9px] font-black uppercase text-gray-400 ml-1">Estado Civil</label>
                    <select name="estado_civil" class="w-full rounded-xl border-gray-100 bg-gray-50 text-xs font-bold focus:bg-white">
                        @foreach(App\Enums\EstadoCivil::cases() as $estado)
                            <option value="{{ $estado->value }}" {{ old('estado_civil', $pastor->estado_civil ?? '') == $estado->value ? 'selected' : '' }}>{{ $estado->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100">
            <h3 class="text-xxs font-black uppercase text-gray-400 tracking-[0.3em] mb-6 flex items-center gap-2">
                <ion-icon name="business-outline" class="text-lg text-amber-500"></ion-icon> Vida Ministerial
            </h3>
            
            <div class="space-y-4">
                <div class="space-y-1">
                    <label class="text-[9px] font-black uppercase text-gray-400 ml-1">Igreja Designada</label>
                    <select name="igreja_id" class="w-full rounded-xl border-gray-100 bg-gray-50 text-xs font-bold focus:bg-white">
                        <option value="">Selecione uma Igreja</option>
                        @foreach ($igrejas as $igreja)
                            <option value="{{ $igreja->id }}" {{ old('igreja_id', $pastor->igreja_id ?? '') == $igreja->id ? 'selected' : '' }}>{{ $igreja->nome }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[9px] font-black uppercase text-gray-400 ml-1">Entrada</label>
                        <input type="date" name="dt_entrada" value="{{ old('dt_entrada', optional($pastor->dt_entrada)->format('Y-m-d') ?? '') }}"
                            class="w-full rounded-xl border-gray-100 bg-gray-50 text-xs font-bold">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[9px] font-black uppercase text-gray-400 ml-1">Saída (se houver)</label>
                        <input type="date" name="dt_saida" value="{{ old('dt_saida', optional($pastor->dt_saida)->format('Y-m-d') ?? '') }}"
                            class="w-full rounded-xl border-gray-100 bg-gray-50 text-xs font-bold">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-10 bg-slate-900 rounded-[3rem] mt-8 shadow-2xl shadow-indigo-200/20 relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8 opacity-10">
            <ion-icon name="shield-checkmark" class="text-9xl text-white"></ion-icon>
        </div>

        <div class="md:col-span-2 flex justify-between items-center mb-4 relative">
            <div>
                <h3 class="text-xs font-black uppercase text-emerald-400 tracking-[0.3em] flex items-center gap-2">
                    <ion-icon name="key-outline"></ion-icon> Credenciais de Acesso
                </h3>
                <p class="text-slate-500 text-[10px] font-bold mt-1 uppercase tracking-tight">Deixe em branco para manter a senha atual</p>
            </div>
            <span class="px-3 py-1 bg-emerald-500/10 text-emerald-500 rounded-full text-[8px] font-black uppercase tracking-widest border border-emerald-500/20">🔒 Criptografia AES-256</span>
        </div>

        <div class="space-y-2 relative">
            <label for="password" class="text-[9px] font-black uppercase text-slate-400 ml-1">Nova Senha</label>
            <input type="password" name="password" id="password" autocomplete="new-password" placeholder="••••••••"
                class="w-full rounded-2xl border-transparent bg-white/5 px-4 py-3 text-sm font-bold text-white focus:bg-white focus:text-slate-900 focus:ring-4 focus:ring-indigo-500/20 transition-all outline-none">
        </div>

        <div class="space-y-2 relative">
            <label for="password_confirmation" class="text-[9px] font-black uppercase text-slate-400 ml-1">Confirmar Nova Senha</label>
            <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" placeholder="••••••••"
                class="w-full rounded-2xl border-transparent bg-white/5 px-4 py-3 text-sm font-bold text-white focus:bg-white focus:text-slate-900 focus:ring-4 focus:ring-indigo-500/20 transition-all outline-none">
        </div>
    </div>
</div>