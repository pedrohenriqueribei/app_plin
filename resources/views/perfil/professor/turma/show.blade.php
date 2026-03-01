@extends('perfil.layouts.base')

@section('titulo', 'Minha Turma')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <!-- Cabeçalho de Contexto -->
    <div class="mb-8 border-b pb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <span class="text-sm font-semibold text-blue-600 uppercase tracking-wider">Turma de {{ $escala->dt_escala_formatado }}</span>
                <h1 class="text-3xl font-extrabold text-blue-900 tracking-tight">{{ $escala->culto->nome }}</h1>
            </div>
            
            <div class="flex flex-wrap gap-3">
                <span class="font-extrabold inline-flex items-center px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-800 border">
                    <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    {{ $escala->classe->nome }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-blue-50 text-blue-700 border border-blue-100">
                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Prof. {{ $escala->professor->nome }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6 p-4">

        <!-- Quantidade de check-ins realizados -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs sm:text-sm font-semibold text-gray-500 uppercase tracking-wider">Check-ins Realizados</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-4xl sm:text-5xl font-black text-blue-900 leading-none">
                        {{ $checkinCriancas->count() }}
                    </span>
                    <span class="text-lg sm:text-xl font-medium text-gray-400">crianças</span>
                </div>
            </div>
            <div class="hidden sm:flex p-4 bg-blue-50 rounded-2xl">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
        </div>

        <!-- Quantidade de presentes -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs sm:text-sm font-semibold text-gray-500 uppercase tracking-wider">Presenças Confirmadas</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-4xl sm:text-5xl font-black text-green-600 leading-none">
                        {{ $totalPresentes }}
                    </span>
                    <span class="text-lg sm:text-xl font-medium text-gray-400">crianças</span>
                </div>
            </div>
            <div class="hidden sm:flex p-4 bg-green-50 rounded-2xl">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <!-- Qauantidade de faltas -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs sm:text-sm font-semibold text-gray-500 uppercase tracking-wider">Faltas</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-4xl sm:text-5xl font-black text-red-700 leading-none">
                        {{ $totalFaltas }}
                    </span>
                    <span class="text-lg sm:text-xl font-medium text-gray-400">crianças</span>
                </div>
            </div>
            <div class="hidden sm:flex p-4 bg-red-50 rounded-2xl">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
        </div>

        <!-- Qauantidade de crianças com alergias -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs sm:text-sm font-semibold text-gray-500 uppercase tracking-wider">Alergicas</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-4xl sm:text-5xl font-black text-orange-700 leading-none">
                        {{ $totalComAlergia }}
                    </span>
                    <span class="text-lg sm:text-xl font-medium text-gray-400">crianças</span>
                </div>
            </div>
            <div class="hidden sm:flex p-4 bg-orange-50 rounded-2xl">
                <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
        </div>
        
        <!-- Qauantidade com restrição alimentar -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs sm:text-sm font-semibold text-gray-500 uppercase tracking-wider">Com Restrição Alimentar</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-4xl sm:text-5xl font-black text-blue-500 leading-none">
                        {{ $totalComRestricaoAlimentar }}
                    </span>
                    <span class="text-lg sm:text-xl font-medium text-gray-400">crianças</span>
                </div>
            </div> 
            <div class="hidden sm:flex p-4 bg-blue-50 rounded-2xl">
                <svg class="w-8 h-8 text-blue-600" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
                        viewBox="0 0 469.35 469.35" xml:space="preserve">
                    <g>
                        <g>
                            <path style="fill:#062ef6;" d="M11.305,91.198l6.178,6.178c-16.834,44.26-7.519,96.185,28.133,131.837l194.517,194.517
                                c24.215,24.215,55.957,36.327,87.699,36.327c14.989,0,29.946-2.796,44.138-8.194l6.186,6.186
                                c17.728,17.728,49.983,14.217,72.044-7.844c22.061-22.061,25.573-54.315,7.844-72.044l-10.421-10.421
                                c10.884-41.277,0.26-87.049-32.1-119.409L221.006,53.814c-24.215-24.215-55.957-36.327-87.699-36.327
                                c-10.673,0-21.321,1.488-31.71,4.227L91.184,11.302C73.456-6.427,41.202-2.915,19.141,19.146
                                C-2.904,41.215-6.424,73.469,11.305,91.198z M327.832,435.67c-26.613,0-51.633-10.364-70.458-29.182L62.856,211.972
                                c-18.818-18.818-29.182-43.837-29.182-70.458c0-8.47,1.162-16.745,3.203-24.743l315.698,315.698
                                C344.577,434.508,336.302,435.67,327.832,435.67z M133.315,41.873c26.613,0,51.633,10.364,70.458,29.182L398.29,265.572
                                c18.818,18.818,29.182,43.837,29.182,70.458c0,3.674-0.244,7.316-0.634,10.917l-304.44-304.44
                                C125.999,42.117,129.641,41.873,133.315,41.873z M34.813,51.107c5.17-0.658,10.201-1.065,15.103-1.179
                                c12.412-0.301,23.914,1.227,34.238,4.975c18.265,6.633,32.864,20.232,42.35,43.09c7.657,18.444,4.845,48.804,33.14,54.478
                                c10.128,2.032,22.947,3.764,31.701,10.031c17.33,12.412,30.588,26.085,34.985,47.796c7.616,37.546,23.207,61.249,62.549,68.979
                                c16.729,3.284,37.497,6.844,49.666,20.321c14.599,16.176,22.345,35.522,27.857,56.437c7.072,26.816,16.842,35.4,42.041,38.383
                                c2.65,0.317,5.406,0.585,8.413,0.788c7.763,0.528,11.681,6.836,11.73,12.908c0.041,5.446-3.04,10.681-9.267,11.404
                                c-0.78,0.089-1.593,0.138-2.471,0.081c-10.746-0.732-20.338-2.008-28.84-4.284c-21.565-5.763-35.985-18.119-43.228-45.601
                                c-8.511-32.279-18.403-58.282-54.34-65.337c-18.915-3.715-39.407-7.82-54.437-20.939c-18.671-16.306-26.548-33.904-31.409-57.875
                                c-8.779-43.301-39.846-42.716-73.043-57.176c-24.142-10.518-16.867-35.701-24.678-54.535
                                C95.932,87.483,81.292,76.566,59.629,74.615c-7.405-0.667-15.631-0.293-24.817,0.878c-2.357,0.301-4.3-0.057-5.934-0.788
                                C19.694,70.567,21.758,52.782,34.813,51.107z"/>
                        </g>
                    </g>
                </svg>

            </div>
        </div>

        <!-- Quantidade de PNEs -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-xs sm:text-sm font-semibold text-gray-500 uppercase tracking-wider">PNE</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-4xl sm:text-5xl font-black text-purple-900 leading-none">
                        {{ $totalPne }}
                    </span>
                    <span class="text-lg sm:text-xl font-medium text-gray-400">crianças</span>
                </div>
            </div>
            <div class="hidden sm:flex p-4 bg-purple-50 rounded-2xl">
                <svg class="w-8 h-8 text-purple-600" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M9 6.82954C10.1652 6.4177 11 5.30646 11 4.00024C11 2.34339 9.65686 1.00024 8 1.00024C6.34315 1.00024 5 2.34339 5 4.00024C5 5.30646 5.83481 6.4177 7 6.82954V12.0002C7 13.6571 8.34315 15.0002 10 15.0002H14.9296C15.264 15.0002 15.5762 15.1673 15.7617 15.4455L18.4913 19.54C19.1914 20.5901 20.6772 20.7373 21.5696 19.8448L22.7071 18.7074C23.0976 18.3168 23.0976 17.6837 22.7071 17.2931C22.3166 16.9026 21.6834 16.9026 21.2929 17.2931L20.1554 18.4306L17.4258 14.3361C16.8694 13.5015 15.9327 13.0002 14.9296 13.0002H10C9.44772 13.0002 9 12.5525 9 12.0002V11.0002H15C15.5523 11.0002 16 10.5525 16 10.0002C16 9.44796 15.5523 9.00025 15 9.00025H9V6.82954ZM8 5.10758C7.38844 5.10758 6.89267 4.61181 6.89267 4.00024C6.89267 3.38868 7.38844 2.89291 8 2.89291C8.61157 2.89291 9.10734 3.38868 9.10734 4.00024C9.10734 4.61181 8.61157 5.10758 8 5.10758Z" fill="#800080"/>
                    <path d="M4.6328 9.07414C5.10517 8.78987 5.69738 9.0279 5.91645 9.53381C6.13552 10.0397 5.89604 10.6205 5.43795 10.9272C4.92993 11.2673 4.48018 11.6911 4.10882 12.1826C3.53598 12.9408 3.16922 13.8345 3.04425 14.7765C2.91928 15.7185 3.04036 16.6768 3.3957 17.5582C3.75103 18.4395 4.32852 19.2138 5.07194 19.8058C5.81535 20.3977 6.69937 20.787 7.63791 20.9359C8.57646 21.0847 9.53756 20.988 10.4276 20.6552C11.3177 20.3223 12.1065 19.7647 12.7171 19.0366C13.1129 18.5645 13.4251 18.0313 13.6428 17.46C13.8391 16.9448 14.3514 16.5813 14.8936 16.6815C15.4357 16.7816 15.8004 17.3054 15.6291 17.8295C15.3326 18.7372 14.8644 19.583 14.2468 20.3194C13.4147 21.3117 12.3399 22.0716 11.1269 22.5252C9.91394 22.9787 8.6042 23.1105 7.32518 22.9077C6.04617 22.7048 4.84148 22.1742 3.82838 21.3676C2.81528 20.561 2.02831 19.5058 1.54407 18.3047C1.05983 17.1037 0.894836 15.7977 1.06514 14.5139C1.23545 13.2302 1.73525 12.0124 2.51589 10.9791C3.09523 10.2123 3.81459 9.56654 4.6328 9.07414Z" fill="#800080"/>
                </svg>
            </div>
        </div>
    </div>


    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md mt-10">
        <legend class="text-lg font-semibold mb-2"> <strong class="">{{ $checkinCriancas->count() }} Crianças </strong> </legend>

        @if($checkinCriancas->isEmpty())
            <p class="text-gray-600">Nenhuma criança realizou o check-in ainda.</p>
        @else
            <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200">
            <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="py-2 px-4 border-b"></th>
                        <th class="py-2 px-4 border-b">Nome</th>
                        <th class="py-2 px-4 border-b">Sexo</th>
                        <th class="py-2 px-4 border-b">Idade</th>
                        <th class="py-2 px-4 border-b">Responsável</th>
                        <th class="py-2 px-4 border-b">Presença</th>
                        <!--<th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Horário do Check-in</th>-->
                        <th class="py-2 px-4 border-b">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($checkinCriancas as $checkin)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b">
                                @if($checkin->crianca->foto)
                                    <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                        <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" alt="Foto da criança" class="w-full h-full object-cover">
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-sm">
                                <a href="{{ route('perfil.professor.escala.turma.checkin.crianca', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" class="link">
                                    {{ $checkin->crianca->nome }}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-sm">{{ $checkin->crianca->sexo_enum }}</td>
                            <td class="px-4 py-2 text-sm text-center">{{ $checkin->crianca->idade }}</td>
                            <td class="px-4 py-2 text-sm">{{ $checkin->mae->nome ?? $checkin->pai->nome ?? '-' }}</td>
                            <td class="px-4 py-2 text-sm">{{ $checkin->presenca_formatada  }}</td>
                            <!--<td class="px-4 py-2">{{ \Carbon\Carbon::parse($checkin->created_at)->format('H:i') }}</td>-->
                            <td class="px-4 py-2">
                                @if($escala->estaNoHorarioDoCulto())
                                    <form action="{{ route('perfil.professor.escala.turma.chamada.presenca', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" method="POST" class="mt-4">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="link text-sm">Marcar presença</button>
                                    </form>

                                    <form action="{{ route('perfil.professor.escala.turma.chamada.falta', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" method="POST" class="mt-4">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="link-red text-sm">Marcar falta</button>
                                    </form>
                                    
                                    @if($checkin->temChamadaEmAberto())
                                        <div class="text-center">
                                            <a href="{{ route('perfil.professor.escala.turma.checkin.crianca', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" class="link">
                                                Ver acionamento do responsável
                                            </a>
                                        </div>
                                    @else
                                        <div class="text-center">
                                            <a href="{{ route('perfil.professor.escala.turma.chamar.responsavel.create', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" class="text-sm text-blue-600 font-semibold hover:text-yellow-400">
                                                Chamar responsável
                                            </a>
                                        </div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        
                        <!--Exibir observação do responsável se houver -->
                        @if($checkin->observacao_responsavel)
                        <tr>
                            <td class="bg-yellow-200 text-yellow-900 font-bold col-span-7" colspan="7">
                                {{ $checkin->observacao_responsavel }}
                            </td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
            </div>
            </div>
        @endif
    </fieldset>

    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor ]) }}" class="botao_verde">Voltar</a>
        
    </div>
</main>


@endsection