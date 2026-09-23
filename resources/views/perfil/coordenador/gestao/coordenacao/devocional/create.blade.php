@extends('perfil.layouts.base')

@section('titulo', 'Novo Devocional')

@section('conteudo')

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    {{-- CABEÇALHO DA PÁGINA --}}
    <div class="flex items-center gap-4 mb-10">
        <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-indigo-200 dark:shadow-none">
            <ion-icon name="add-circle" class="text-2xl"></ion-icon>
        </div>
        <div>
            <h1 class="text-3xl font-black text-slate-800 dark:text-white tracking-tight">
                Novo Devocional
            </h1>
            <p class="text-slate-500 dark:text-slate-400 font-medium">
                Crie um plano espiritual estruturado para sua comunidade.
            </p>
        </div>
    </div>

    <form
        action="{{ route('perfil.coordenador.igreja.coordenacao.devocional.store', compact('coordenador', 'igreja')) }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-10"
    >
        @csrf

        {{-- SEÇÃO 01: DADOS PRINCIPAIS --}}
        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 p-8 md:p-10 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-5 text-6xl font-black select-none text-slate-900 dark:text-white">01</div>
            
            <div class="flex items-center gap-3 mb-8">
                <span class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-sm">1</span>
                <h2 class="text-xl font-bold text-slate-800 dark:text-white">Informações Gerais</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- TÍTULO --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Título do Plano</label>
                    <input type="text" name="titulo" value="{{ old('titulo') }}" 
                        placeholder="Ex: 7 Dias de Gratidão"
                        class="w-full h-14 px-5 rounded-2xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">
                    @error('titulo') <p class="text-xs text-red-500 mt-2 font-semibold ml-1">{{ $message }}</p> @enderror
                </div>

                {{-- DESCRIÇÃO --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Descrição / Objetivo</label>
                    <textarea name="descricao" rows="3" 
                        placeholder="Descreva brevemente o propósito deste devocional..."
                        class="w-full p-5 rounded-2xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">{{ old('descricao') }}</textarea>
                    @error('descricao') <p class="text-xs text-red-500 mt-2 font-semibold ml-1">{{ $message }}</p> @enderror
                </div>

                {{-- DATAS --}}
                <div class="group">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Início</label>
                    <div class="relative">
                        <input type="date" name="data_inicio" value="{{ old('data_inicio') }}"
                            class="w-full h-14 px-5 rounded-2xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">
                    </div>
                    @error('data_inicio') <p class="text-xs text-red-500 mt-2 font-semibold ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="group">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Término</label>
                    <div class="relative">
                        <input type="date" name="data_fim" value="{{ old('data_fim') }}"
                            class="w-full h-14 px-5 rounded-2xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all">
                    </div>
                    @error('data_fim') <p class="text-xs text-red-500 mt-2 font-semibold ml-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Status do Devocional <span class="text-rose-500">*</span>
                    </label>

                    <div class="relative rounded-2xl shadow-sm">
                        <!-- Ícone do campo -->
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <ion-icon name="flag-outline" class="text-lg"></ion-icon>
                        </div>

                        <select name="status" 
                                id="status" 
                                class="block w-full rounded-2xl  pl-11 pr-10 py-3 text-sm text-slate-800 bg-white font-medium focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all appearance-none cursor-pointer">
                            
                            @php
                                $statuses = $statuses ?? \App\Enums\StatusDevocional::cases();
                            @endphp

                            @foreach($statuses as $status)
                                <option value="{{ $status->value }}" 
                                    {{ old('status', \App\Enums\StatusDevocional::EM_CRIACAO->value) === $status->value ? 'selected' : '' }}>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Seta customizada para o Select -->
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400">
                            <ion-icon name="chevron-down-outline" class="text-sm"></ion-icon>
                        </div>
                    </div>

                    <!-- Mensagem de Erro de Validação -->
                    @error('status')
                        <p class="text-xs font-semibold text-rose-500 flex items-center gap-1 mt-1">
                            <ion-icon name="alert-circle-outline"></ion-icon>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- SEÇÃO 02: TAREFAS --}}
        <div class="bg-slate-50/50 dark:bg-slate-900/50 rounded-[2.5rem] border-2 border-dashed border-slate-200 dark:border-slate-800 p-8 md:p-10 relative">
            <div class="absolute top-0 right-0 p-8 opacity-5 text-6xl font-black select-none text-slate-900 dark:text-white">02</div>
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold text-sm">2</span>
                    <div>
                        <h2 class="text-xl font-bold text-slate-800 dark:text-white">Cronograma de Tarefas</h2>
                        <p class="text-sm text-slate-500 font-medium italic">Adicione o conteúdo para cada dia.</p>
                    </div>
                </div>
            </div>

            <div id="tasks-container" class="space-y-8">
                @foreach(old('tarefas', [[]]) as $i => $tarefa)
                    <div class="task-item bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-3xl shadow-sm hover:shadow-md transition-shadow p-6 md:p-8 relative">
                        <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-50 dark:border-slate-800">
                            <span class="task-title px-4 py-1 bg-slate-100 dark:bg-slate-800 rounded-full text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">
                                Tarefa {{ $loop->iteration }}
                            </span>
                            <button type="button" class="remove-task flex items-center gap-2 text-red-400 hover:text-red-600 text-xs font-bold uppercase tracking-tighter transition">
                                <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                                Remover
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Título da Tarefa</label>
                                <input type="text" name="tarefas[{{ $i }}][titulo]" value="{{ $tarefa['titulo'] ?? '' }}" 
                                    class="w-full h-12 px-4 rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                @error("tarefas.$i.titulo") <p class="text-xs text-red-500 mt-2 font-semibold">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Dia da Semana</label>
                                <select name="tarefas[{{ $i }}][dia_semana]" 
                                    class="w-full h-12 px-4 rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                    <option value="">Selecione...</option>
                                    @foreach(\App\Enums\DiaSemana::cases() as $dia)
                                        <option value="{{ $dia->value }}" @selected(($tarefa['dia_semana'] ?? '') == $dia->value)>{{ $dia->label() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Imagem de Capa</label>
                                <input type="file" name="tarefas[{{ $i }}][imagem]" 
                                    class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Texto de Apoio / Sugestão de Leitura</label>
                                <textarea name="tarefas[{{ $i }}][sugestao_leitura]" rows="3" 
                                    class="w-full p-4 rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-all">{{ $tarefa['sugestao_leitura'] ?? '' }}</textarea>
                            </div>

                            <div class="md:col-span-2 grid grid-cols-1 lg:grid-cols-2 gap-4 bg-slate-50 dark:bg-slate-800/50 p-6 rounded-2xl border border-slate-100 dark:border-slate-800">
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Rótulo do Vídeo</label>
                                    <input type="text" name="tarefas[{{ $i }}][video_texto]" value="{{ $tarefa['video_texto'] ?? '' }}" placeholder="Ex: Reflexão em Vídeo"
                                        class="w-full h-11 px-4 rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Link do Vídeo (YouTube/Vimeo)</label>
                                    <input type="url" name="tarefas[{{ $i }}][video_url]" value="{{ $tarefa['video_url'] ?? '' }}" placeholder="https://..."
                                        class="w-full h-11 px-4 rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white text-sm font-mono">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" id="add-task"
                class="w-full py-4 mt-8 bg-white dark:bg-slate-900 border-2 border-dashed border-indigo-200 dark:border-slate-700 rounded-3xl text-indigo-600 dark:text-indigo-400 font-bold hover:border-indigo-500 hover:bg-indigo-50 dark:hover:bg-indigo-900/10 transition-all flex items-center justify-center gap-2 group">
                <ion-icon name="add-outline" class="text-2xl group-hover:rotate-90 transition-transform"></ion-icon>
                Adicionar Novo Dia ao Plano
            </button>
        </div>

        {{-- BOTÕES DE AÇÃO --}}
        <div class="flex flex-col sm:flex-row items-center justify-end gap-4 pt-6">
            <a href="{{ route('perfil.coordenador.igreja.coordenacao.devocional.index', compact('coordenador', 'igreja')) }}"
                class="w-full sm:w-auto px-8 py-4 text-slate-500 dark:text-slate-400 font-bold text-sm uppercase tracking-widest hover:text-slate-800 transition">
                Descartar
            </a>
            <button type="submit"
                class="w-full sm:w-auto px-10 py-4 bg-indigo-600 text-white rounded-2xl font-black text-sm uppercase tracking-[0.2em] shadow-xl shadow-indigo-200 dark:shadow-none hover:bg-indigo-700 hover:-translate-y-1 active:scale-95 transition-all">
                Salvar Devocional
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {

        const addTaskButton = document.getElementById('add-task');
        const tasksContainer = document.getElementById('tasks-container');

        /*
        |--------------------------------------------------------------------------
        | CONTADOR GLOBAL
        |--------------------------------------------------------------------------
        */

        let taskIndex = document.querySelectorAll('.task-item').length;

        /*
        |--------------------------------------------------------------------------
        | PRÓXIMO ÍNDICE
        |--------------------------------------------------------------------------
        */

        function getNextIndex() {
            return taskIndex++;
        }

        /*
        |--------------------------------------------------------------------------
        | ATUALIZA TÍTULOS
        |--------------------------------------------------------------------------
        */

        function updateTaskTitles() {

            document.querySelectorAll('.task-item').forEach((task, index) => {

                const title = task.querySelector('.task-title');

                if (title) {
                    title.textContent = `Tarefa ${index + 1}`;
                }

            });

        }

        /*
        |--------------------------------------------------------------------------
        | TEMPLATE
        |--------------------------------------------------------------------------
        */

        function createTaskTemplate(index) {

            return `
                <div class="task-item border border-slate-200 dark:border-slate-700 rounded-2xl p-5">

                    <div class="flex items-center justify-between mb-4">

                        <h3 class="task-title font-semibold text-slate-700 dark:text-slate-200">
                            Tarefa ${document.querySelectorAll('.task-item').length + 1}
                        </h3>

                        <button
                            type="button"
                            class="remove-task text-red-500 hover:text-red-700 text-sm"
                        >
                            Remover
                        </button>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- TÍTULO --}}
                        <div class="md:col-span-2">

                            <label class="block text-sm font-medium mb-2">
                                Título
                            </label>

                            <input
                                type="text"
                                name="tarefas[${index}][titulo]"
                                class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-indigo-500 focus:border-indigo-500"
                            >

                        </div>

                        {{-- IMAGEM --}}
                        <div>

                            <label class="block text-sm font-medium mb-2">
                                Imagem
                            </label>

                            <input
                                type="file"
                                name="tarefas[${index}][imagem]"
                                class="
                                    w-full text-sm
                                    border border-slate-300
                                    dark:border-slate-700
                                    dark:bg-slate-800
                                    dark:text-white
                                    rounded-xl

                                    file:mr-4
                                    file:px-4
                                    file:py-2
                                    file:rounded-lg
                                    file:border-0
                                    file:bg-indigo-600
                                    file:text-white
                                    hover:file:bg-indigo-700
                                "
                            >

                        </div>

                        {{-- DIA DA SEMANA --}}
                        <div>

                            <label class="block text-sm font-medium mb-2">
                                Dia da Semana
                            </label>

                            <select
                                name="tarefas[${index}][dia_semana]"
                                class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            >

                                <option value="">
                                    Selecione
                                </option>

                                {!! collect(\App\Enums\DiaSemana::cases())
                                    ->map(fn($dia) => "<option value='{$dia->value}'>{$dia->label()}</option>")
                                    ->implode('') !!}

                            </select>

                        </div>

                        {{-- SUGESTÃO --}}
                        <div class="md:col-span-2">

                            <label class="block text-sm font-medium mb-2">
                                Sugestão de Leitura
                            </label>

                            <textarea
                                name="tarefas[${index}][sugestao_leitura]"
                                rows="3"
                                class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            ></textarea>

                        </div>

                        {{-- VÍDEO --}}
                        <div class="md:col-span-2 w-full">

                            <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 w-full">

                                {{-- TEXTO DO VÍDEO --}}
                                <div class="w-full">

                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">
                                        Texto do Vídeo
                                    </label>

                                    <input
                                        type="text"
                                        name="tarefas[${index}][video_texto]"
                                        placeholder="Ex: Assista esta reflexão"
                                        class="w-full h-14 px-5 rounded-2xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 dark:text-white text-base shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                    >

                                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                                        Texto exibido acima do vídeo.
                                    </p>

                                </div>

                                {{-- URL DO VÍDEO --}}
                                <div class="w-full">

                                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">
                                        URL do Vídeo
                                    </label>

                                    <input
                                        type="url"
                                        name="tarefas[${index}][video_url]"
                                        placeholder="https://youtube.com/..."
                                        class="w-full h-14 px-5 rounded-2xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 dark:text-white text-base shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                    >

                                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                                        Cole o link do vídeo do YouTube, Vimeo etc.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            `;
        }

        /*
        |--------------------------------------------------------------------------
        | ADICIONAR TAREFA
        |--------------------------------------------------------------------------
        */

        addTaskButton.addEventListener('click', () => {

            const index = getNextIndex();

            tasksContainer.insertAdjacentHTML(
                'beforeend',
                createTaskTemplate(index)
            );

            updateTaskTitles();

        });

        /*
        |--------------------------------------------------------------------------
        | REMOVER TAREFA
        |--------------------------------------------------------------------------
        */

        document.addEventListener('click', (e) => {

            if (!e.target.classList.contains('remove-task')) {
                return;
            }

            const tasks = document.querySelectorAll('.task-item');

            if (tasks.length <= 1) {

                alert('O devocional precisa ter pelo menos uma tarefa.');

                return;
            }

            e.target.closest('.task-item').remove();

            updateTaskTitles();

        });

        /*
        |--------------------------------------------------------------------------
        | INIT
        |--------------------------------------------------------------------------
        */

        updateTaskTitles();

    });

</script>
@endsection