<div>
    <!-- The only way to do great work is to love what you do. - Steve Jobs -->
</div>
@extends('perfil.layouts.base')

@section('titulo', 'Check-in')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow bg-white-300 flex-1 overflow-hidden m-3">

    @component('msg_feedback_session')
    @endcomponent
    
    <h2 class="titulo-1">Check-in</h2>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Pai</legend>
        <div class="mt-2">
            <table>
                <tr>
                    <!-- Foto -->
                    @if($pai->foto)
                        <td class="mb-4 md:col-span-2 flex justify-start">
                            <img src="{{ asset('storage/' . $pai->foto) }}" alt="Foto do pai" class="w-12 h-10 object-cover  mx-auto shadow">
                        </td>
                    @endif
                    <td>
                        <!-- Dados pessoais -->
                        <div class="mx-2"><strong>Nome:</strong> {{ $pai->nome }}</div>
                    </td>
                    <td>
                        <div class="mx-2"><strong>CPF: </strong>{{ $pai->cpf }}</div>
                    </td>
                    <td>
                        <div class="mx-2"><strong>Telefone: </strong>{{ $pai->telefone }}</div>
                    </td>
                </tr>
            </table>

        </div>
    </fieldset>

    <br>

    <form action="{{ route('perfil.pai.crianca.checkin', ['pai' => $pai]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
            <legend class="text-lg font-semibold mb-2">Check-in em</legend>
            <div class="mt-2">
                @if($culto)
                    <label for="dia">Culto</label>
                    <input type="text" name="culto" id="culto" value="{{ $culto->nome }}" readonly class="w-full p-2 border border-gray-300 rounded">
                    <input type="hidden" name="culto_id" id="culto_id" value="{{ $culto->id }}">
                @endif

                @if($evento)
                    <label for="dia">Evento</label>
                    <input type="text" name="evento" id="evento" value="{{ $evento->nome }}" readonly class="w-full p-2 border border-gray-300 rounded">
                    <input type="hidden" name="evento_id" id="evento_id" value="{{ $evento->id }}">
                @endif

                @if(is_null($culto) && is_null($evento))
                    <div class="bg-red-100 text-red-800 border border-red-400 p-4 rounded-md mt-2">
                        <strong>Não é possível fazer check-in.</strong> Não foi encontrado culto ou evento neste horário. 
                    </div>
                @endif
            </div>
        </fieldset>

        
        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md mt-6">
            <legend class="text-lg font-semibold mb-2">Selecionar o filho(a)</legend>
            <div class="mt-2">    
                <select name="crianca_id" id="crianca_id" class="w-full p-2 border border-gray-300 rounded" {{ is_null($culto) && is_null($evento) ? 'disabled' : ''  }}>
                    @error('crianca_id') border-red-500 @else border-gray-300 @enderror">

                    @foreach ($pai->filhos as $filho)
                        <option value="{{ $filho->id }}">{{ $filho->nome }}</option>
                    @endforeach
                </select>

                @error('crianca_id')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror

                @if ($errors->has('checkin'))
                    <div class="bg-red-100 text-red-800 border border-red-400 p-4 rounded-md mb-4 mt-2">
                        {{ $errors->first('checkin') }}
                    </div>
                @endif
            </div>
        </fieldset>

        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md mt-6">
            <div class="mt-2">
                <h3 class="text-xl font-semibold mb-4">Observação</h3>
                <textarea name="observacao_responsavel" id="observacao_responsavel" class="w-full p-2 border border-gray-300 rounded"></textarea>
            </div>
        </fieldset>

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Fazer Check-in
            </button>
            
        </div>

        <input type="hidden" id="igreja_id" name="igreja_id" value="{{ $igreja->id }}">
    </form>

    <br><br><br><br><br>

    <p>Você está na:</p>
    <h2 class="titulo-2">{{ $igreja->nome }}</h2>

    <h4 class="titulo-4">Quero fazer inscrição do(a) meu(minha) filho(a) em um evento dessa igreja</h4><br>
    <a href="{{ route('perfil.pai.inscricao.index', ['pai' => $pai, 'igreja' => $igreja]) }}" class="botao_alegre px-4 py-2 mt-4">Fazer inscrição</a>
</main>

@endsection