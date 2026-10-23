<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\CoordenadorLoginController;
use App\Http\Controllers\Auth\MaeLoginController;
use App\Http\Controllers\Auth\PaiLoginController;
use App\Http\Controllers\Auth\ProfessorLoginController;
use App\Http\Controllers\Auth\UserAdminLoginController;
use App\Http\Controllers\CoordenadorController;
use App\Http\Controllers\CriancaController;
use App\Http\Controllers\IgrejaController;
use App\Http\Controllers\MaeController;
use App\Http\Controllers\PaiController;
use App\Http\Controllers\PastorController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VincularFilhosController;
use App\Http\Controllers\ClasseAlunoController;
use App\Http\Controllers\ContratosAdminController;
use App\Http\Controllers\CoordenacaoController;
use App\Http\Controllers\CoordenacaoDepartamentoInfantilController;
use App\Http\Controllers\CoordenadorCheckinController;
use App\Http\Controllers\CuidadosEmCheckins;
use App\Http\Controllers\CultoController;
use App\Http\Controllers\DepartamentoInfantilController;
use App\Http\Controllers\DepartamentoMidiaController;
use App\Http\Controllers\DevocionalController;
use App\Http\Controllers\DevocionalMaeController;
use App\Http\Controllers\DevocionalPaiController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\EscalaController;
use App\Http\Controllers\EscalaEventoController;
use App\Http\Controllers\EscalaProfessorController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\EventoGestaoController;
use App\Http\Controllers\GestaoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InscricaoController;
use App\Http\Controllers\IntegrantesEquipeController;
use App\Http\Controllers\MaeCheckInController;
use App\Http\Controllers\MaeDashboardController;
use App\Http\Controllers\MaeEventoController;
use App\Http\Controllers\MaeInscricaoController;
use App\Http\Controllers\PaiCheckInController;
use App\Http\Controllers\PaiEventoController;
use App\Http\Controllers\PaiInscricaoController;
use App\Http\Controllers\ParcelaContratosController;
use App\Http\Controllers\PerfilCoordenadorController;
use App\Http\Controllers\PerfilCoordenadorIgrejaController;
use App\Http\Controllers\PerfilCoordenadorProfessorController;
use App\Http\Controllers\PerfilMaeController;
use App\Http\Controllers\PerfilMaeProleController;
use App\Http\Controllers\PerfilPaiController;
use App\Http\Controllers\PerfilPaiProleController;
use App\Http\Controllers\PerfilProfessorController;
use App\Http\Controllers\ProfessorAgendaController;
use App\Http\Controllers\ProfessorCheckinController;
use App\Http\Controllers\ProfessorCultoController;
use App\Http\Controllers\ProfessorEventoController;
use App\Http\Controllers\ProfessorReuniaoController;
use App\Http\Controllers\ReuniaoController;
use App\Http\Controllers\SuporteController;
use App\Http\Controllers\TurmaEventoDeProfessorController;
use App\Http\Controllers\TurmaProfessorController;
use App\Http\Controllers\UserAdminController;
use App\Http\Middleware\RedirectOnSessionTimeout;
use App\Models\EscalaEvento;
use App\Models\Igreja;
use Illuminate\Cache\RedisTagSet;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('registrar', function(){
    return redirect()->route('home');
})->name('registrar');

Route::get('login', function(){
    return redirect()->route('home');
})->name('login');

//rota para voltar
Route::get('voltar', function() {
    return redirect()->back();
})->name('voltar');

//rota para enviar para página de check-in de uma igreja
Route::get('igreja/{igreja}/checkin', function($igrejaId){
    //guardar a rota
    session(['url.intended' => url()->current()]);
    
    //para caso login de mãe
    if(auth('mae')->check()){
        return redirect()->route('perfil.mae.checkin.index', ['igreja' => $igrejaId]);
    }
    //para caso login de pai
    if(auth('pai')->check()){
        return redirect()->route('perfil.pai.checkin.index', ['igreja' => $igrejaId]);
    }

    //para caso login de professor
    if(auth('professor')->check()){
        return redirect()->route('perfil.professor.igreja.checkin.create', ['professor' => auth('professor')->user(), 'igreja' => $igrejaId]);
    }

    // Se não estiver logado ou for outro tipo de usuário
    return redirect()->route('login')->with('error', 'Você precisa estar autenticado como pai ou mãe para acessar o check-in.');
})->name('igreja.checkin');

Route::get('igreja/{igreja}/devocionais', function (Igreja $igreja) {
    // Para caso login de mãe
    if (auth('mae')->check()) {
        return redirect()->route('perfil.mae.devocional.index', [
            'igreja' => $igreja, 
            'mae' => auth('mae')->user()
        ]);
    }
    
    // Para caso login de pai
    if (auth('pai')->check()) {
        return redirect()->route('perfil.pai.devocional.index', [
            'igreja' => $igreja, 
            'pai' => auth('pai')->user()
        ]);
    }

    // Para professor
    if (auth('professor')->check()) {
        return redirect()->route('perfil.professor.igreja.devocional.index', [
            'professor' => auth('professor')->user(), 
            'igreja' => $igreja
        ]);
    }

    // Para coordenador
    if (auth('coordenador')->check()) {
        return redirect()->route('perfil.coordenador.igreja.devocional.index', [
            'coordenador' => auth('coordenador')->user(), 
            'igreja' => $igreja
        ]);
    }

    return redirect()->route('login')->with('error', 'Você precisa estar autenticado para acessar os devocionais.');
})->name('igreja.devocionais');

//rota para enviar para página de eventos de uma igreja
Route::get('igreja/{igreja}/eventos', function($igrejaId){
    
    //para caso login de mãe
    if(auth('mae')->check()){
        return redirect()->route('perfil.mae.inscricao.index', ['igreja' => $igrejaId, 'mae' => auth('mae')->user() ]);
    }
    
    //para caso login de pai
    if(auth('pai')->check()){
        return redirect()->route('perfil.pai.inscricao.index', ['igreja' => $igrejaId, 'pai' => auth('pai')->user() ]);
    }

    //para professor
    if(auth('professor')->check()){
        return redirect()->route('perfil.professor.igreja.evento.index', ['professor' => auth('professor')->user(), 'igreja' => $igrejaId]);
    }

    //para coordenador
    if(auth('coordenador')->check()){
        return redirect()->route('perfil.coordenador.igreja.evento.index', ['coordenador' => auth('coordenador')->user(), 'igreja' => $igrejaId]);
    }

    // Se não estiver logado ou for outro tipo de usuário
    return redirect()->route('login')->with('error', 'Você precisa estar autenticado para acessar o check-in.');
})->name('igreja.eventos');

/*
    rotas gerais
*/
Route::get('home', [HomeController::class, 'home'])->name('home');
Route::get('boas_vindas', function(){
    return view('boas_vindas');
})->name('boas_vindas');
Route::get('quero-organizar-meu-ministerio-infantil', function(){
    return view('landing');
})->name('landing.page');
Route::get('/igreja/{igreja}/departamentoMidia', [DepartamentoMidiaController::class, 'acionarResponsaveis'])->name('departamento.midia.chamadas');
Route::get('/igreja/{igreja}/departamentoMidia/checkin/{check_in}/acionamento/{chamada}', [DepartamentoMidiaController::class, 'show'])->name('departamento.midia.chamadas.show');

// Rota para exibir o formulário
Route::get('/fale-conosco', [SuporteController::class, 'faleConosco'])->name('fale_conosco');
// Rota para processar o envio (POST)
Route::post('/fale-conosco', [SuporteController::class, 'enviarContato'])->name('fale_conosco.enviar');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
*/

//rotas administrativas
Route::prefix('admin')->name('admin.')->group(function(){
    Route::get('registrar',[UserAdminLoginController::class, 'registrarUserAdmin'])->name('registrar');
    Route::post('store',[UserAdminLoginController::class, 'store'])->name('store');
    Route::get('login', [UserAdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [UserAdminLoginController::class, 'autenticar'])->name('login.submit')->middleware('throttle:5,1');
    Route::get('logout', [UserAdminLoginController::class, 'logout'])->name('logout');
    
    Route::middleware(['auth:user_admin'])->group(function () {
        Route::get('show/{user_admin}', [UserAdminController::class, 'show'])->name('show');
        Route::get('edit/{user_admin}', [UserAdminController::class, 'edit'])->name('edit');
        Route::delete('destroy/{user_admin}', [UserAdminController::class, 'destroy'])->name('destroy');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('crianca', CriancaController::class);
        Route::resource('mae', MaeController::class);
        Route::resource('pai', PaiController::class);
        Route::resource('professor', ProfessorController::class);
        Route::resource('coordenador', CoordenadorController::class);
        Route::resource('pastor', PastorController::class);
        Route::resource('igreja', IgrejaController::class);
        Route::resource('igreja/{igreja}/departamento', DepartamentoInfantilController::class);

        Route::get('vincular-filhos', [VincularFilhosController::class, 'index'])->name('vincular-filhos.index');
        Route::get('vincular-filhos/{crianca}', [VincularFilhosController::class, 'showVincularForm'])->name('vincular-filhos.showVincularForm');
        Route::patch('vincular-filhos/{crianca}', [VincularFilhosController::class, 'update'])->name('vincular-filhos.update');
        
        Route::resource('classe-aluno', ClasseAlunoController::class);

        //carregar classes de acordo com a igreja selecionada via ajax
        Route::get('/classes-igreja/{igreja}', [ProfessorController::class, 'classesPorIgreja']);

        //contratos
        Route::resource('contratos', ContratosAdminController::class);

        //parcelas de contratos
        Route::patch('parcela/{parcela_contrato}/pagar', [ParcelaContratosController::class, 'pagar'])->name('parcela.pagar');

        Route::get('/mensagens', [SuporteController::class, 'index'])->name('mensagens.index');
        Route::patch('/mensagens/{contato}/ler', [SuporteController::class, 'marcarComoLido'])->name('mensagens.ler');
    });
});




//rotas para login de mãe
Route::prefix('perfil/mae')->name('perfil.mae.')->group(function() {

    Route::get('login', [MaeLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [MaeLoginController::class, 'login'])->name('login.submit');
    Route::get('logout', [MaeLoginController::class, 'logout'])->name('logout');
    Route::get('registrar', [MaeLoginController::class, 'registroDeMae'])->name('registrar');
    Route::post('registrar', [MaeLoginController::class, 'store'])->name('store')->middleware('throttle:5,1');
    
    Route::get('boas_vindas_de_mae', [MaeLoginController::class,'boasvindas']);
    //Route::get('index/{mae}', [PerfilMaeController::class, 'index'])->name('index')->middleware('auth:mae');
    
    // Área autenticada
    Route::middleware(['web', RedirectOnSessionTimeout::class, 'auth:mae'])->group(function(){
        Route::get('show/{mae}', [PerfilMaeController::class, 'show'])->name('show');
        Route::get('edit/{mae}', [PerfilMaeController::class, 'edit'])->name('edit');
        Route::put('update/{mae}', [PerfilMaeController::class, 'update'])->name('update');
        Route::delete('destroy/{mae}', [PerfilMaeController::class, 'destroy'])->name('destroy');
        Route::get('{mae}/alterar/senha', [PerfilMaeController::class, 'formPassword'])->name('form.password');
        Route::patch('{mae}/alterar/senha', [PerfilMaeController::class, 'updatePassword'])->name('update.password');

        Route::prefix('{mae}/prole')->name('prole.')->group(function(){
            Route::patch('/vincular-filho', [PerfilMaeProleController::class, 'vincular'])->name('vincular');
            Route::get('create', [PerfilMaeProleController::class, 'create'])->name('create');
            Route::post('store', [PerfilMaeProleController::class, 'store'])->name('store');
            Route::get('edit/{crianca}', [PerfilMaeProleController::class, 'edit'])->name('edit');
            Route::put('update/{crianca}', [PerfilMaeProleController::class, 'update'])->name('update');
            Route::get('show/{crianca}', [PerfilMaeProleController::class, 'show'])->name('show');
        });

        //check-in
        Route::get('igreja/{igreja}/checkin', [MaeCheckInController::class, 'index'])->name('checkin.index');
        Route::post('{mae}/crianca/checkin', [MaeCheckInController::class, 'checkin'])->name('crianca.checkin');

        //inscrição
        Route::prefix('{mae}/igreja/{igreja}')->name('inscricao.')->group(function () {
            Route::get('/', [MaeInscricaoController::class, 'index'])->name('index');

            Route::get('evento/{evento}/create', [MaeInscricaoController::class, 'create'])->name('create');
            Route::post('evento/{evento}/store', [MaeInscricaoController::class, 'store'])->name('store');
            Route::get('evento/{evento}/inscricao/{inscricao}', [MaeInscricaoController::class, 'show'])->name('show');

            Route::get('evento/{evento}/inscricao/{inscricao}/parcela/{parcela_inscricao}', [MaeInscricaoController::class, 'formAnexarComprovantePagamento'])->name('anexar.comprovante.form');
            Route::put('evento/{evento}/inscricao/{inscricao}/parcela/{parcela_inscricao}', [MaeInscricaoController::class, 'anexarComprovanteStore'])->name('anexar.comprovante.store');
            Route::patch('evento/{evento}/cancelar/{inscricao}', [MaeInscricaoController::class, 'cancelar'])->name('cancelar');
        });

        //devocionais
        Route::prefix('/igreja/{igreja}')->name('devocional.')->group(function () {
            Route::get('/', [DevocionalMaeController::class, 'index'])->name('index');
            Route::get('devocional/{devocional}', [DevocionalMaeController::class, 'show'])->name('show');
        });

    });
});

//rotas para login de pai
Route::prefix('perfil/pai')->name('perfil.pai.')->group(function() {
    Route::get('registrar', [PaiLoginController::class, 'registroDePai'])->name('registrar');
    Route::post('registrar', [PaiLoginController::class, 'store'])->name('store');

    Route::get('login', [PaiLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [PaiLoginController::class, 'login'])->name('login.submit')->middleware('throttle:5,1');
    Route::get('logout', [PaiLoginController::class, 'logout'])->name('logout');

    // Área autenticada
    Route::middleware(['web', RedirectOnSessionTimeout::class, 'auth:pai'])->controller(PerfilPaiController::class)->group(function(){
        //rotas de pai
        Route::get('show/{pai}', 'show')->name('show');
        Route::get('edit/{pai}', 'edit')->name('edit');
        Route::put('update/{pai}', 'update')->name('update');
        Route::delete('destroy/{pai}', 'destroy')->name('destroy');
        Route::get('{pai}/alterar/senha', 'formPassword')->name('form.password');
        Route::patch('{pai}/alterar/senha', 'updatePassword')->name('update.password');
        
        //rotas de filhos
        Route::prefix('{pai}/prole')->name('prole.')->controller(PerfilPaiProleController::class)->group(function() {
            Route::patch('/vincular-filho', 'vincular')->name('vincular');
            Route::get  ('create', 'create')->name('create');
            Route::post ('store', 'store')->name('store');
            Route::get  ('edit/{crianca}', 'edit')->name('edit');
            Route::put  ('update/{crianca}', 'update')->name('update');
            Route::get  ('show/{crianca}', 'show')->name('show');
        });

        //check-in
        Route::get('igreja/{igreja}/checkin', [PaiCheckInController::class, 'index'])->name('checkin.index');
        Route::post('{pai}/crianca/checkin', [PaiCheckInController::class, 'checkin'])->name('crianca.checkin');

        //inscrição
        Route::prefix('{pai}/inscricao/{igreja}')->name('inscricao.')->group(function () {
            Route::get ('/', [PaiInscricaoController::class, 'index'])->name('index');

            Route::get ('evento/{evento}/create', [PaiInscricaoController::class, 'create'])->name('create');
            Route::post('evento/{evento}/store', [PaiInscricaoController::class, 'store'])->name('store');
            Route::get ('evento/{evento}/inscricao/{inscricao}', [PaiInscricaoController::class, 'show'])->name('show');

            Route::get  ('evento/{evento}/inscricao/{inscricao}/parcela/{parcela_inscricao}', [PaiInscricaoController::class, 'formAnexarComprovantePagamento'])->name('anexar.comprovante.form');
            Route::put  ('evento/{evento}/inscricao/{inscricao}/parcela/{parcela_inscricao}', [PaiInscricaoController::class, 'anexarComprovanteStore'])->name('anexar.comprovante.store');
            Route::patch('evento/{evento}/cancelar/{inscricao}', [PaiInscricaoController::class, 'cancelar'])->name('cancelar');
        });

        Route::prefix('{pai}/devocional/{igreja}')->name('devocional.')->group(function () {
            Route::get('/', [DevocionalPaiController::class, 'index'])->name('index');
            Route::get('devocional/{devocional}', [DevocionalPaiController::class, 'show'])->name('show');
        });
    });
});

//rotas de coordenador
Route::prefix('perfil/coordenador')
    ->name('perfil.coordenador.')
    ->group(function () {
        
    // Login e logout
    Route::get('login', [CoordenadorLoginController::class, 'login'])->name('login');
    Route::post('login', [CoordenadorLoginController::class, 'autenticar'])->name('login.submit')->middleware('throttle:5,1');
    Route::get('logout', [CoordenadorLoginController::class, 'logout'])->name('logout');
    
    // Área autenticada
    Route::middleware(['web', RedirectOnSessionTimeout::class, 'auth:coordenador'])->group(function () {
        
        //rota do javascript para selecionar professores na escala
        Route::get('/ajax/professores-por-classe/{classeId}', [App\Http\Controllers\AjaxController::class, 'professoresPorClasse'])->name('ajax.professores.por.classe');
        
        Route::prefix('{coordenador}')->group(function () {
            
            // Perfil do coordenador
            Route::get('/', [PerfilCoordenadorController::class, 'show'])->name('show');
            Route::get('edit', [PerfilCoordenadorController::class, 'edit'])->name('edit');
            Route::put('update', [PerfilCoordenadorController::class, 'update'])->name('update');
            Route::delete('destroy', [PerfilCoordenadorController::class, 'destroy'])->name('destroy');
            Route::get('/alterar/senha', [PerfilCoordenadorController::class, 'formPassword'])->name('form.password');
            Route::patch('/alterar/senha', [PerfilCoordenadorController::class, 'updatePassword'])->name('update.password');

            // Professor
            Route::prefix('professor')->name('professor.')->group(function () {
                Route::get('create', [PerfilCoordenadorProfessorController::class, 'create'])->name('create');
                Route::post('store', [PerfilCoordenadorProfessorController::class, 'store'])->name('store');
                Route::get('show/{professor}', [PerfilCoordenadorProfessorController::class, 'show'])->name('show');
                Route::get('edit/{professor}', [PerfilCoordenadorProfessorController::class, 'edit'])->name('edit');
                Route::patch('update/{professor}', [PerfilCoordenadorProfessorController::class, 'update'])->name('update');
            });

            // Igreja
            Route::prefix('igreja')->name('igreja.')->group(function () {
                Route::get('{igreja}', [PerfilCoordenadorIgrejaController::class, 'show'])->name('show');

                // Classe de alunos (turmas)
                Route::get('{igreja}/classe/{classeAluno}', [PerfilCoordenadorController::class, 'classeShow'])->name('classe.show');
                
                //Aniversáriantes
                //Route::get('{igreja}/aniversariantes', [PerfilCoordenadorController::class, 'aniversariantes'])->name('aniversariantes');
                Route::get('{igreja}/aniversarios', [PerfilCoordenadorController::class, 'aniversariantesMes'])->name('aniversarios');

                //gestão da coordenação
                Route::prefix('{igreja}/coordenacao')->name('coordenacao.')->controller(CoordenacaoDepartamentoInfantilController::class)->group(function(){
                    Route::get('/', 'index')->name('index');
                    Route::get('/nossas-criancas', 'criancas')->name('criancas.index');
                    Route::get('/show/crianca/{crianca}', 'criancaShow')->name('criancas.show');
                    Route::get('/imagem-negada', 'criancasUsoImagemNegada')->name('criancas.imagem.negada');

                    //devocionais
                    Route::prefix('/devocional')->name('devocional.')->controller(DevocionalController::class)->group(function(){
                        Route::get('/', 'index')->name('index');
                        Route::get('/publicados', 'publicados')->name('publicados');
                        Route::get('/rascunhos', 'rascunhos')->name('rascunhos');
                        Route::get('/create', 'create')->name('create');
                        Route::post('/store', 'store')->name('store');
                        Route::get('/show/{devocional}', 'show')->name('show');
                        Route::get('/edit/{devocional}', 'edit')->name('edit');
                        Route::put('/update/{devocional}', 'update')->name('update');
                        Route::delete('/excluir/{devocional}', 'destroy')->name('destroy');
                    });
                });

                //cultos da igreja
                Route::prefix('{igreja}/culto')->name('culto.')->group(function () {
                    Route::get('/', [CultoController::class, 'index'])->name('index');
                    Route::get('create', [CultoController::class, 'create'])->name('create');
                    Route::post('/', [CultoController::class, 'store'])->name('store');
                    Route::get('{culto}', [CultoController::class, 'show'])->name('show');
                    Route::get('{culto}/edit', [CultoController::class, 'edit'])->name('edit');
                    Route::put('{culto}', [CultoController::class, 'update'])->name('update');
                    Route::delete('{culto}', [CultoController::class, 'destroy'])->name('destroy');

                    //check-ins
                    Route::get('{culto}/checkins', [CultoController::class, 'checkins'])->name('checkins.index');
                    Route::get('{culto}/alergicas', [CuidadosEmCheckins::class, 'alergicas'])->name('cuidados.alergicas');
                    Route::get('{culto}/restricao-alimentar', [CuidadosEmCheckins::class, 'restricaoAlimentar'])->name('cuidados.restricao.alimentar');
                    Route::get('{culto}/pne', [CuidadosEmCheckins::class, 'pne'])->name('cuidados.pne');
                    Route::get('{culto}/medicamentos', [CuidadosEmCheckins::class, 'medicadas'])->name('cuidados.medicadas');
                });

                //eventos da igreja
                Route::prefix('{igreja}/evento')->name('evento.')->group(function () {
                    Route::get('/', [EventoController::class, 'index'])->name('index');
                    Route::get('create', [EventoController::class, 'create'])->name('create');
                    Route::post('/', [EventoController::class, 'store'])->name('store');
                    Route::get('{evento}', [EventoController::class, 'show'])->name('show');
                    Route::get('{evento}/edit', [EventoController::class, 'edit'])->name('edit');
                    Route::put('{evento}', [EventoController::class, 'update'])->name('update');
                    Route::delete('{evento}', [EventoController::class, 'destroy'])->name('destroy');

                    //GESTÃO DE EVENTOS
                    Route::prefix('{evento}/gestao')->name('gestao.')->group(function () {
                        Route::get('/', [EventoGestaoController::class, 'index'])->name('index');
                        Route::get('/{inscricao}/confirmarInscricaoPendente', [EventoGestaoController::class, 'confirmarInscricaoPendente'])->name('confirmar.pendente');
                    });

                    //INSCRITOS DE EVENTOS
                    Route::get('{evento}/inscritos', [EventoController::class, 'inscritos'])->name('inscritos');
                    Route::post('eventos/{evento}/inscricoes/{inscricao}/checkin', [EventoController::class, 'storeCheckIn'])->name('checkin.store');

                    //EQUIPE DE EVENTOS
                    Route::prefix('{evento}/equipe')->name('equipe.')->group(function () {
                        Route::get('/', [EquipeController::class, 'index'])->name('index');
                        Route::get('create', [EquipeController::class, 'create'])->name('create');
                        Route::post('store', [EquipeController::class, 'store'])->name('store');
                        Route::get('{equipe}', [EquipeController::class, 'show'])->name('show');
                        Route::get('{equipe}/edit', [EquipeController::class, 'edit'])->name('edit');
                        Route::put('{equipe}/update', [EquipeController::class, 'update'])->name('update');
                        Route::delete('{equipe}/destroy', [EquipeController::class, 'destroy'])->name('destroy');

                        Route::prefix('{equipe}/integrantes')->name('integrantes.')->group(function() {
                            Route::get('/', [IntegrantesEquipeController::class, 'index'])->name('index');
                            Route::get('create', [IntegrantesEquipeController::class, 'create'])->name('create');
                            Route::post('store', [IntegrantesEquipeController::class, 'store'])->name('store');
                            Route::patch ('{integrante}/update', [IntegrantesEquipeController::class, 'update'])->name('update');
                            Route::delete('{integrante}/destroy', [IntegrantesEquipeController::class, 'destroy'])->name('destroy');
                            Route::patch('{integrante}/marcar/concluido', [IntegrantesEquipeController::class, 'marcarComoRealizado'])->name('marcar.concluido');
                            ROute::patch('{integrante}/marcar/nao/concluido', [IntegrantesEquipeController::class, 'desmarcar'])->name('marcar.nao.concluido');
                        });
                    });
                });

                //Inscrição em eventos
                Route::prefix('{igreja}/inscricao')->name('inscricao.')->group(function() {
                    Route::get('/', [InscricaoController::class, 'index'])->name('index');
                    Route::get('create', [InscricaoController::class, 'create'])->name('create');
                    Route::post('/', [InscricaoController::class, 'store'])->name('store');
                    Route::get('{inscricao}', [InscricaoController::class, 'show'])->name('show');
                    Route::get('{inscricao}/edit', [InscricaoController::class, 'edit'])->name('edit');
                    Route::put('{inscricao}', [InscricaoController::class, 'update'])->name('update');
                    Route::delete('{inscricao}', [InscricaoController::class, 'destroy'])->name('destroy');
                    Route::get('{inscricao}/comprovantedepagamento', [InscricaoController::class, 'comprovante'])->name('comprovante');
                    Route::patch('{inscricao}/confirmarpagamento/parcela/{parcela_inscricao}', [InscricaoController::class, 'confirmarPagamento'])->name('confirmar.pagamento');
                    Route::patch('{inscricao}/rejeitarpagamento/parcela/{parcela_inscricao}', [InscricaoController::class, 'rejeitarPagamento'])->name('rejeitar.pagamento');
                    Route::put('{inscricao}/cancelarinscricao', [InscricaoController::class, 'cancelarInscricao'])->name('cancelar');
                    Route::put('{inscricao}/isentarinscricao', [InscricaoController::class, 'isentarInscricao'])->name('isentar');
                    Route::put('{inscricao}/retornarpendente', [InscricaoController::class, 'retornarPendente'])->name('retornar.pendente');
                });

                //coordenação de ensino
                Route::get('{igreja}/agenda', [CoordenacaoController::class, 'agenda'])->name('agenda.index');

                //escala de professores
                Route::prefix('{igreja}/escala')->name('escala.')->group(function () {
                    Route::get('/', [EscalaController::class, 'index'])->name('index');
                    Route::get('/create', [EscalaController::class, 'create'])->name('create');
                    Route::post('/store', [EscalaController::class, 'store'])->name('store');
                    Route::get('/{escala}/editar', [EscalaController::class, 'edit'])->name('edit');
                    Route::put('/{escala}', [EscalaController::class, 'update'])->name('update');
                    Route::delete('/{escala}', [EscalaController::class, 'destroy'])->name('destroy');
                    Route::get('/culto/{culto}/show', [EscalaController::class, 'show'])->name('show');
                    Route::patch('{escala}/lancarPresenca/{professor}', [EscalaController::class, 'lancarPresenca'])->name('lancar.presenca');
                    Route::patch('{escala}/lancarFalta/{professor}', [EscalaController::class, 'lancarFalta'])->name('lancar.falta');
                    Route::get  ('/nao/confirmadas', [EscalaController::class, 'naoConfirmadas'])->name('nao.confirmadas');
                    Route::get  ('/pendente/confirmacao', [EscalaController::class, 'pendenteConfirmacao'])->name('pendente.confirmacao');
                    Route::get  ('{escala}/substituir', [EscalaController::class, 'substituir'])->name('substituir');
                    Route::patch('{escala}/substituir/escala', [EscalaController::class, 'updateSubstituir'])->name('update.substituir');

                    //escala em eventos
                    Route::prefix('/evento/{evento}')->name('evento.')->group(function () {
                        Route::get('/show', [EscalaEventoController::class, 'show'])->name('show');
                        Route::get('/create', [EscalaEventoController::class, 'create'])->name('create');
                        Route::post('/store', [EscalaEventoController::class, 'store'])->name('store');
                        Route::get('/edit/{escala_evento}/professor/{professor}', [EscalaEventoController::class, 'edit'])->name('edit');
                        Route::put('/update/{escala_evento}/professor/{professor}', [EscalaEventoController::class, 'update'])->name('update');

                        Route::patch('{escala_evento}/lancarpresenca/{professor}', [EscalaEventoController::class, 'lancarPresenca'])->name('lancar.presenca');
                        Route::patch('{escala_evento}/lancarFalta/{professor}', [EscalaEventoController::class, 'lancarFalta'])->name('lancar.falta');
                        Route::delete('{escala_evento}/cancelarescala/{professor}', [EscalaEventoController::class, 'destroy'])->name('cancelar');
                        Route::get   ('/{escala_evento}/substituir/escala/evento', [EscalaEventoController::class, 'formSubstituir'])->name('form.substituir');
                        Route::patch ('/{escala_evento}/substituir/escala/evento', [EscalaEventoController::class, 'updadeSubstituir'])->name('update.substituir');
                    });

                });

                Route::prefix('{igreja}/reuniao')->name('reuniao.')->group(function () {
                    Route::get('/', [ReuniaoController::class, 'index'])->name('index');
                    Route::get('/create', [ReuniaoController::class, 'create'])->name('create');
                    Route::post('/', [ReuniaoController::class, 'store'])->name('store');
                    Route::get('/{reuniao}', [ReuniaoController::class, 'show'])->name('show');
                    Route::get('/edit/{reuniao}', [ReuniaoController::class, 'edit'])->name('edit');
                    Route::put('/update/{reuniao}',    [ReuniaoController::class, 'update'])->name('update');
                    Route::delete('/{reuniao}', [ReuniaoController::class, 'destroy'])->name('destroy');

                    Route::get('/{reuniao}/participantes', [ReuniaoController::class, 'participantes'])->name('participantes.index');
                    Route::post('/{reuniao}/add/participante', [ReuniaoController::class, 'adicionarParticipante'])->name('participantes.add');
                    Route::patch('/{reuniao}/add/todos/professores', [ReuniaoController::class, 'adicionarTodosProfessores'])->name('professores.add');

                    Route::patch('/{reuniao}/confirmar/{participante}', 
                        [ReuniaoController::class, 'confirmarPresenca']
                    )->name('confirmar');

                    Route::patch('/presente/{participante}', 
                        [ReuniaoController::class, 'marcarPresente']
                    )->name('presente');
                });

                Route::prefix('{igreja}/checkin')->name('checkin.')->group(function () {
                    //check-ins do dia (hoje)
                    Route::get('/hoje', [CoordenadorCheckinController::class, 'checkinsHoje'])->name('hoje');
                    Route::get('/{check_in}', [CoordenadorCheckinController::class, 'show'])->name('crianca.show');
                    Route::patch('/{check_in}', [CoordenadorCheckinController::class, 'atualizarTurma'])->name('crianca.atualizar.turma');
                    Route::post ('/{culto}/checkin-manual-cood', [CoordenadorCheckinController::class, 'checkinManual'])->name('manual');
                });
            });
        });
    });
});

//rotas de professor
Route::prefix('perfil/professor')->name('perfil.professor.')->group(function(){
    //login
    Route::get('login', [ProfessorLoginController::class, 'login'])->name('login');
    Route::post('login', [ProfessorLoginController::class, 'autenticar'])->name('login.submit');
    Route::get('logout', [ProfessorLoginController::class, 'logout'])->name('logout');
    Route::get('registrar', [ProfessorLoginController::class, 'registrar'])->name('registrar');
    Route::post('registrar', [ProfessorLoginController::class, 'store'])->name('store');

    //área autenticada
    Route::middleware(['web', RedirectOnSessionTimeout::class, 'auth:professor'])->group(function () {

        Route::prefix('{professor}')->group(function(){

            //perfil professor
            Route::get('/', [PerfilProfessorController::class, 'show'])->name('show');
            Route::get('edit', [PerfilProfessorController::class, 'edit'])->name('edit');
            Route::put('update', [PerfilProfessorController::class, 'update'])->name('update');
            Route::delete('destroy', [PerfilProfessorController::class, 'destroy'])->name('destroy');
            Route::get('/alterar/senha', [PerfilProfessorController::class, 'formPassword'])->name('form.password');
            Route::patch('/alterar/senha', [PerfilProfessorController::class, 'updatePassword'])->name('update.password');

            Route::prefix('/escala')->name('escala.')->group(function () {
                Route::get('/', [EscalaProfessorController::class, 'index'])->name('index');
                Route::get('/quero_me_escalar', [EscalaProfessorController::class, 'create'])->name('create');
                Route::post('/store', [EscalaProfessorController::class, 'store'])->name('store');
                Route::get('{escala}/show', [EscalaProfessorController::class, 'show'])->name('show');
                Route::delete('{escala}/destroy', [EscalaProfessorController::class, 'destroy'])->name('destroy');
                Route::get('{escala_evento}/show', [EscalaProfessorController::class, 'showEscalaEvento'])->name('evento.show');
                Route::patch('{escala}/confirmar', [EscalaProfessorController::class, 'confirmarEscala'])->name('confirmar');
                Route::patch('{escala}/naoconfirmar', [EscalaProfessorController::class, 'naoConfirmarEscala'])->name('naoconfirmar');
                Route::patch('{escala_evento}/positivo', [EscalaProfessorController::class, 'positivo'])->name('positivo');
                Route::patch('{escala_evento}/negativo', [EscalaProfessorController::class, 'negativo'])->name('negativo');
                Route::patch('{escala}/definir/apoio', [EscalaProfessorController::class, 'definirApoio'])->name('definir.apoio');
                
                //turma para cultos
                Route::prefix('{escala}/turma')->name('turma.')->group(function(){
                    Route::get  ('/', [TurmaProfessorController::class, 'show'])->name('show');
                    Route::get  ('/checkins/{check_in}', [TurmaProfessorController::class, 'criancaShow'])->name('checkin.crianca');
                    Route::patch('/checkins/{check_in}/observacao/atualizar', [TurmaProfessorController::class, 'atualizarObservacaoProfessor'])->name('checkin.observacao');
                    Route::patch('/fazerchamada/checkins/{check_in}/presenca', [TurmaProfessorController::class, 'confirmarPresenca'])->name('chamada.presenca');
                    Route::patch('/fazerchamada/checkins/{check_in}/falta', [TurmaProfessorController::class, 'marcarFalta'])->name('chamada.falta');
                    Route::get  ('/checkins/{check_in}/chamar-responsavel', [TurmaProfessorController::class, 'chamarResponsavel'])->name('chamar.responsavel.create');
                    Route::post ('/checkins/{check_in}/chamar-responsavel', [TurmaProfessorController::class, 'registrarChamadaDoResponsavel'])->name('chamar.responsavel.store');
                    Route::patch('/checkins/{check_in}/confirmar-responsavel/chamada/{chamada}', [TurmaProfessorController::class, 'confirmarChegadaResponsavel'])->name('chamar.responsavel.confirmar');
                    Route::post ('/checkin-manual', [TurmaProfessorController::class, 'checkinManual'])->name('checkin.manual');
                });

                //turma para eventos
                Route::prefix('{escala_evento}/turma/evento')->name('turma.evento.')->group(function(){
                    Route::get  ('/', [TurmaEventoDeProfessorController::class, 'show'])->name('show');
                    Route::get  ('/checkins/{check_in}', [TurmaEventoDeProfessorController::class, 'criancaShow'])->name('checkin.crianca');
                    Route::patch('/checkins/{check-in}/observacao/atualizar', [TurmaEventoDeProfessorController::class, 'atualizarObservacaoProfessor'])->name('checkin.observacao');
                    Route::patch('fazerchamadaevento/checkins/{check_in}/presenca', [TurmaEventoDeProfessorController::class, 'presenca'])->name('chamada.presenca');
                    Route::patch('fazerchamadaevento/checkins/{check_in}/falta', [TurmaEventoDeProfessorController::class, 'falta'])->name('chamada.falta');
                    Route::get  ('/checkins/{check_in}/chamar-responsavel', [TurmaEventoDeProfessorController::class, 'chamarResponsavel'])->name('chamar.responsavel.create');
                });
            });

            //igreja
            Route::prefix('/igreja')->name('igreja.')->group(function(){
                //check-in
                Route::get ('/{igreja}/checkin', [ProfessorCheckinController::class, 'create'])->name('checkin.create');
                Route::post('/{igreja}/checkin', [ProfessorCheckinController::class, 'store'])->name('checkin.store');
                
                //agenda
                Route::prefix('/{igreja}/agenda')->name('agenda.')->group(function(){
                    Route::get('/', [ProfessorAgendaController::class, 'index'])->name('index');
                    Route::get('/dia/{data}', [ProfessorAgendaController::class, 'dia'])->name('dia');
                });

                //culto
                Route::prefix('/{igreja}/culto/{culto}/{data}')->name('culto.')->group(function() {
                    Route::get('/', [ProfessorCultoController::class, 'show'])->name('show');
                });

                //evento
                Route::prefix('/{igreja}/evento')->name('evento.')->group(function(){
                    Route::get('/{evento}', [ProfessorEventoController::class, 'show'])->name('show');
                    Route::get('com/inscricoes/abertas', [ProfessorEventoController::class, 'index'])->name('index');
                });

                //reunião
                Route::prefix('/{igreja}/reuniao/{reuniao}')->name('reuniao.')->group(function(){
                    Route::get('/', [ProfessorReuniaoController::class, 'show'])->name('show');
                    Route::get('/confirmar/presenca', [ProfessorReuniaoController::class, 'confirmarPresenca'])->name('confirmar.presenca');
                });
            });
        });
    });
});

//require __DIR__.'/auth.php';
