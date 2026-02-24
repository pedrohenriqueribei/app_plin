@extends('layouts.simples')

@section('titulo', 'Contratos')

@section('conteudo')

<div class="mx-auto bg-grey-400 mt-24">
    
    <!--Screen-->
    <div class="min-h-screen flex flex-col"> 
        
        <div class="flex flex-1">
            @component('admin._component._menu.barra_lateral')
            @endcomponent
            
            <!--Main-->
            <main class="bg-white-300 flex-1 p-3 overflow-hidden bg-white m-3 rounded shadow ">
                @component('msg_feedback_session')
                @endcomponent
    
                <h2 class="titulo-1">Contratos ( <span class="text-orange-500 font-bold text-7xl"> {{ $contratos->count() }}</span> )</h2>

                <div class="mb-4 flex justify-end">
                    <a href="{{ route('admin.contratos.create') }}" class="botao_verde mb-2">Novo Contrato</a><br>
                </div>

                <div class="overflow-x-auto">
                    <table class="table text-grey-darkest">
                        <thead class="bg-grey-dark text-white text-normal">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Nome do Contrato</th>
                                <th scope="col">Data Início</th>
                                <th scope="col">Data Fim</th>
                                <th scope="col">Status</th>
                                <th scope="col">Valor</th>
                                <th scope="col">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contratos as $contrato)
                                <tr class="hover:bg-gray-100"> 
                                    <td class="py-2 px-4 border-b">{{ $contrato->id }}</td>
                                    <td class="py-2 px-4 border-b">
                                        {{ $contrato->nome_contrato }}
                                    </td>
                                    <td class="py-2 px-4 border-b">{{ $contrato->dt_inicio_contrato_formatado }}</td>
                                    <td class="py-2 px-4 border-b">{{ $contrato->dt_termino_contrato_formatado }}</td>
                                    <td class="py-2 px-4 border-b">{{ $contrato->status_contrato }}</td>
                                    <td class="py-2 px-4 border-b">{{ $contrato->vl_contrato_formatado }}</td>
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('admin.contratos.show', ['contrato' => $contrato]) }}" class="link">Abrir</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhum contrato cadastrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
</div>

@endsection

