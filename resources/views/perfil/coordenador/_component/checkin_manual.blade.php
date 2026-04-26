<!-- Funcionalidade do coordenador fazer check-in da criança -->
    <div class="bg-green-600 rounded-3xl shadow-lg shadow-green-200 p-6 mb-10 overflow-hidden relative">
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-green-500 rounded-full opacity-50"></div>
        
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-white">
                <h3 class="text-lg font-black uppercase tracking-tight">Check-in Manual</h3>
                <p class="text-green-100 text-xs font-medium">A criança está em sala mas não consta na lista? Adicione-a agora.</p>
            </div>

            <form action="{{ route('perfil.coordenador.igreja.checkin.manual', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto ]) }}" 
                method="POST" 
                class="flex-1 w-full max-w-md flex gap-2">
                @csrf

                <div class="flex-1 relative">
                    <input 
                        list="criancas-list"
                        id="crianca_input"
                        placeholder="Digite o nome da criança..."
                        class="w-full h-12 pl-4 pr-10 rounded-2xl border-none bg-white/10 text-white placeholder-green-200 focus:bg-green-500 focus:text-slate-800 focus:ring-4 focus:ring-green-400/30 transition-all font-bold text-sm">

                    <datalist id="criancas-list">
                        @foreach($criancasDisponiveis as $crianca)
                            <option 
                                value="{{ $crianca->nome }} ({{ $crianca->idade_label }} )" 
                                data-id="{{ $crianca->id }}">
                            </option>
                        @endforeach
                    </datalist>

                    <input type="hidden" name="crianca_id" id="crianca_id">
                </div>

                <button type="submit" 
                    class="h-12 px-6 bg-white text-green-600 font-black rounded-2xl hover:bg-green-50 transition-all shadow-lg active:scale-95 flex items-center gap-2 text-[10px] uppercase tracking-widest">
                    <ion-icon name="add-circle" class="text-lg"></ion-icon> Incluir
                </button>
            </form>
        </div>
    </div>





<!-- Script para capturar o id da criança --> 
@section('scripts')
    <script>
        document.getElementById('crianca_input').addEventListener('input', function () {
            let input = this.value;
            let options = document.querySelectorAll('#criancas-list option');

            options.forEach(option => {
                if(option.value === input){
                    document.getElementById('crianca_id').value = option.dataset.id;
                }
            });
        });
    </script>
@endsection
