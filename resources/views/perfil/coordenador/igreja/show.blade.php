@extends('perfil.layouts.base')

@section('titulo', 'Painel da Igreja')

@section('conteudo')
<div class="max-w-5xl mx-auto my-12 px-4">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Painel da Igreja</h1>
            <p class="text-gray-500">Gerenciamento de atividades, equipes e programações.</p>
        </div>
        <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" 
           class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Voltar ao Perfil
        </a>
    </div>

    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="p-8">
            <div class="flex flex-col md:flex-row gap-8 items-center md:items-start">
                @if($igreja->logo)
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-1000"></div>
                        <img src="{{ asset('storage/' . $igreja->logo) }}" alt="logo" class="relative w-44 h-44 object-cover rounded-2xl shadow-lg border-4 border-white">
                    </div>
                @endif

                <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
                    <div class="md:col-span-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $igreja->ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $igreja->ativo ? 'Ativa' : 'Inativa' }}
                        </span>
                        <h2 class="text-2xl font-bold text-gray-800 mt-2">{{ $igreja->nome }}</h2>
                    </div>
                    
                    <div class="text-sm"><p class="text-gray-500 uppercase text-xs font-semibold">CNPJ</p><p class="text-gray-900 font-medium">{{ $igreja->cnpj }}</p></div>
                    <div class="text-sm"><p class="text-gray-500 uppercase text-xs font-semibold">Razão Social</p><p class="text-gray-900 font-medium">{{ $igreja->razao_social }}</p></div>
                    <div class="text-sm"><p class="text-gray-500 uppercase text-xs font-semibold">Telefone</p><p class="text-gray-900 font-medium">{{ $igreja->telefone }}</p></div>
                    <div class="text-sm"><p class="text-gray-500 uppercase text-xs font-semibold">Tipo de Unidade</p><p class="text-gray-900 font-medium">{{ $igreja->tipo_formatado }}</p></div>
                </div>
            </div>
        </div>
    </div>

    <!-- PASTORES -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        
        <section class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <span class="w-2 h-6 bg-indigo-600 rounded-full"></span> Pastores
            </h3>
            <div class="space-y-4">
                @forelse($igreja->pastores as $pastor)
                <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 transition">
                    <img src="{{ $pastor->foto ? asset('storage/' . $pastor->foto) : asset('img/default-user.png') }}" class="w-12 h-12 rounded-full object-cover border-2 border-indigo-100">
                    <span class="font-medium text-gray-700">{{ $pastor->nome }}</span>
                </div>
                @empty
                    <p class="text-sm text-gray-400 italic">Nenhum pastor cadastrado.</p>
                @endforelse
            </div>
        </section>

        <section class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <span class="w-2 h-6 bg-blue-600 rounded-full"></span> Classes & Turmas
            </h3>
            <div class="grid grid-cols-1 gap-3">
                @forelse($igreja->classeAlunos as $turma)
                <a href="{{ route('perfil.coordenador.igreja.classe.show', ['coordenador' => $coordenador, 'classeAluno' => $turma , 'igreja' => $igreja]) }}" 
                   class="flex items-center justify-between p-4 border border-gray-100 rounded-xl hover:bg-blue-50 hover:border-blue-200 transition group">
                    <div class="flex items-center gap-3">
                        @if($turma->foto)
                            <img src="{{ asset('storage/' . $turma->foto) }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 font-bold">
                                {{ substr($turma->nome, 0, 1) }}
                            </div>
                        @endif
                        <span class="font-semibold text-gray-700 group-hover:text-blue-700">{{ $turma->nome }}</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                @empty
                    <p class="text-sm text-gray-400 italic">Nenhuma turma cadastrada.</p>
                @endforelse
            </div>
        </section>
    </div>

    

    <!-- CULTOS -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="border-b border-gray-100 p-6 flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800">Programação de Cultos</h3>
            <a href="{{ route('perfil.coordenador.igreja.culto.create', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
               class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                + Novo Culto
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Culto</th>
                        <th class="px-6 py-4 font-semibold">Dia</th>
                        <th class="px-6 py-4 font-semibold">Horário</th>
                        <th class="px-6 py-4 font-semibold"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($igreja->cultos as $culto)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($culto->banner)
                                    <img src="{{ asset('storage/' . $culto->banner) }}" class="w-10 h-10 rounded object-cover shadow-sm">
                                @endif
                                <span class="font-bold text-gray-700">{{ $culto->nome }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 text-sm font-medium">{{ $culto->dia_semana_enum }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs font-mono">{{ $culto->hr_inicio }} - {{ $culto->hr_fim }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('perfil.coordenador.igreja.culto.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold text-sm">Detalhes</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-8 text-center text-gray-400 italic">Nenhum culto agendado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    

    <!-- ENDEREÇO -->
    @if($igreja->endereco)
    <div class="bg-gray-900 rounded-2xl p-8 text-white shadow-lg relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8 opacity-10">
            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/></svg>
        </div>
        <h3 class="text-lg font-bold mb-6 flex items-center gap-2"> Localização </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
            <div>
                <p class="text-gray-400 uppercase text-xs font-bold tracking-widest mb-1">Endereço</p>
                <p>{{ $igreja->endereco->logradouro }}, {{ $igreja->endereco->numero }}</p>
                <p>{{ $igreja->endereco->bairro }}</p>
            </div>
            <div>
                <p class="text-gray-400 uppercase text-xs font-bold tracking-widest mb-1">Cidade</p>
                <p>{{ $igreja->endereco->cidade }} - {{ $igreja->endereco->estado }}</p>
                <p>CEP: {{ $igreja->endereco->cep }}</p>
            </div>
            <div>
                <p class="text-gray-400 uppercase text-xs font-bold tracking-widest mb-1">Complemento</p>
                <p>{{ $igreja->endereco->complemento ?: 'Sem observações' }}</p>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection