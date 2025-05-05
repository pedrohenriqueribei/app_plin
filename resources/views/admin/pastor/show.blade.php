@extends('layouts.simples')

@section('titulo', 'Detalhes do pastor')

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
                <h2 class="text-3xl font-bold mb-6 text-center text-cyan-700 font-[Poppins]">Detalhes do pastor</h2>

                <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
                    <div class="mt-8">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <!-- Foto -->
                            @if($pastor->foto)
                                <div class="mb-4 md:col-span-2 text-center">
                                    <img src="{{ asset('storage/' . $pastor->foto) }}" alt="Foto do pastor" class="w-40 h-40 object-cover rounded-full mx-auto shadow">
                                </div>
                            @endif

                            <h3 class="text-xl font-semibold mb-4 text-center">Dados Pessoais</h3><br>

                            <div><strong>Nome:</strong> {{ $pastor->nome }}</div>
                            <div><strong>CPF:</strong> {{ $pastor->cpf }}</div>
                            <div><strong>Telefone:</strong> {{ $pastor->telefone }}</div>
                            <div><strong>Email:</strong> {{ $pastor->email }}</div>
                            <div><strong>Data de Nascimento:</strong> {{ \Carbon\Carbon::parse($pastor->data_nasc)->format('d/m/Y') }}</div>
                            <div><strong>Estado Civil:</strong> {{ $pastor->estado_civil_enum }}</div>
                            <div><strong>Sexo: </strong>{{ $pastor->sexo_enum }}</div>
                            <div><strong>Igreja</strong> {{ $pastor->igreja->nome ?? '' }} </div>
                            <div><strong>Ativo desde:</strong> {{ $pastor->dt_entrada ? \Carbon\Carbon::parse($pastor->dt_entrada)->format('d/m/Y') : 'Não informado' }}</div>
                        </div>
                    </div>
                </fieldset>

                <div class="mt-6 flex justify-center  gap-4">
                    <a href="{{ route('admin.pastor.edit', ['pastor' => $pastor->id]) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Editar</a>
                    <a href="{{ route('admin.pastor.index') }}" class="bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded hover:bg-gray-400 duration-200">Voltar</a>
                </div>

            </main>
        </div>
    </div>
</div>

@endsection
