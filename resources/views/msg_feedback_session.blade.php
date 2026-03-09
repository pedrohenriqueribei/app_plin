@if(session()->has('success'))
    <div class="bg-green-100 text-green-800 border border-green-400 p-4 rounded-xl mt-2 font-semibold">
        {{ session('success') }}
    </div>
@endif

@if(session()->has('error') || $errors->any())
    <div class="bg-red-100 text-red-800 border border-red-400 p-4 rounded-xl mt-2">
        @if(session()->has('error'))
            <p class="font-bold">{{ session('error') }}</p>
        @endif

        @if($errors->any())
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li class="text-sm font-bold uppercase tracking-tighter">{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endif

@if(session()->has('adv'))
    <div class="bg-yellow-100 text-yellow-800 border border-yellow-400 p-4 rounded-xl mt-2 font-bold">
        {{ session('adv') }}
    </div>
@endif

@if(session()->has('info'))
    <div class="bg-blue-100 text-blue-800 border border-blue-400 p-4 rounded-xl mt-2 font-bold">
        {{ session('info') }}
    </div>
@endif