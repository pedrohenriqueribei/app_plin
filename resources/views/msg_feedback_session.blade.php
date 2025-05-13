<!--MENSAGEM DE SUCESSO -->
@if(session()->has('success'))
    <div class="bg-green-100 text-green-800 border border-green-400 p-4 rounded-md mt-2">
        {{ session('success') }}
    </div>
@endif

<!-- MENSAGEM DE ERRO -->
@if(session()->has('error') || $errors->has('nome'))
    <div class="bg-red-100 text-red-800 border border-red-400 p-4 rounded-md mt-2">
        {{ session('error') ?? $errors->first('nome') }}
    </div>
@endif

<!-- MENSAGEM DE ADVERTENCIA -->
@if(session()->has('adv'))
    <div class="bg-yellow-100 text-yellow-800 border border-yellow-400 p-4 rounded-md mt-2">
        {{ session('adv') }}
    </div>
@endif

<!-- MENSAGEM DE INFORMAÇÃO -->
@if(session()->has('info'))
    <div class="bg-blue-100 text-blue-800 border border-blue-400 p-4 rounded-md mt-2">
        {{ session('info') }}
    </div>
@endif

@error('checkin')
    <div class="bg-red-100 text-red-800 border border-red-400 p-4 rounded-md mb-4">
        {{ $message }}
    </div>
@enderror