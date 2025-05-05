@extends('layouts.simples')

@section('titulo', 'Perfil Admin')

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
    
                <h2 class="text-3xl font-bold mb-6 text-center text-cyan-700 font-[Poppins]">Perfil de Admin {{ $user_admin->nome }} </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <!-- Foto -->
                    @if($user_admin->foto)
                        <div class="mb-4 md:col-span-2 text-center">
                            <img src="{{ asset('storage/' . $user_admin->foto) }}" alt="Foto do Admin" class="w-40 h-40 object-cover rounded-full mx-auto shadow">
                        </div>
                    @endif

                    <div><strong>Nome:</strong> {{ $user_admin->nome }}</div>
                    <div><strong>CPF:</strong> {{ $user_admin->cpf }}</div>
                    <div><strong>Telefone:</strong> {{ $user_admin->telefone }}</div>
                    <div><strong>Email:</strong> {{ $user_admin->email }}</div>
                    <div><strong>Data de Nascimento:</strong> {{ \Carbon\Carbon::parse($user_admin->dt_nasc)->format('d/m/Y') }}</div>
                    <div><strong>Estado Civil:</strong> {{ $user_admin->estado_civil_enum }}</div>
                    <div><strong>Função: </strong> {{$user_admin->funcao_enum }} </div>
                    <div><strong>Data de ativação: </strong> {{ \Carbon\Carbon::parse($user_admin->dt_ativacao)->format('d/m/Y') }} </div>
                    @if(!is_null($user_admin->desativacao))
                        <div><strong>Data de Desativação: </strong> {{ \Carbon\Carbon::parse($user_admin->dt_desativacao)->format('d/m/Y') }} </div>
                    @endif
                </div>

                <br>
                
                

                

                <div class="mt-6 flex justify-center  gap-4">
                    <a href="{{ route('admin.edit', ['user_admin' => $user_admin]) }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-yellow-400">Editar</a>
                    <form action="{{ route('admin.destroy', ['user_admin' => $user_admin->id]) }}" method="POST" class="inline content-center">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ml-2 text-red-600 hover:bg-red-600 hover:text-white" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir minha conta</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
</div>

@endsection

