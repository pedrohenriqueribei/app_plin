<?php

use App\Http\Controllers\Auth\CoordenadorLoginController;
use App\Http\Controllers\Auth\MaeLoginController;
use App\Http\Controllers\Auth\PaiLoginController;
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
use App\Http\Controllers\GestaoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaeDashboardController;
use App\Http\Controllers\PerfilCoordenadorController;
use App\Http\Controllers\PerfilMaeController;
use App\Http\Controllers\PerfilPaiController;
use App\Http\Controllers\UserAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('registrar', function(){
    return view('registrar');
})->name('registrar');

Route::get('tipoLogin', function(){
    return view('tipoLogin');
})->name('tipoLogin');

//rota para voltar
Route::get('voltar', function() {
    return back();
});

Route::get('home', [HomeController::class, 'home'])->name('home');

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
    Route::post('login', [UserAdminLoginController::class, 'autenticar'])->name('login.submit');
    Route::get('logout', [UserAdminLoginController::class, 'logout'])->name('logout');
    
    Route::middleware('auth:user_admin')->group(function(){
        Route::get('show/{user_admin}', [UserAdminController::class, 'show'])->name('show');
        Route::get('edit/{user_admin}', [UserAdminController::class, 'edit'])->name('edit');
        Route::delete('destroy/{user_admin}', [UserAdminController::class, 'destroy'])->name('destroy');

        Route::get('dashboard',[GestaoController::class, 'painelInicial'])->name('dashboard');

        Route::resource('crianca', CriancaController::class);
        Route::resource('mae', MaeController::class);
        Route::resource('pai', PaiController::class);
        Route::resource('professor', ProfessorController::class);
        Route::resource('coordenador', CoordenadorController::class);
        Route::resource('pastor', PastorController::class);
        Route::resource('igreja', IgrejaController::class);

        Route::get('vincular-filhos', [VincularFilhosController::class, 'index'])->name('vincular-filhos.index');
        Route::get('vincular-filhos/{crianca}', [VincularFilhosController::class, 'showVincularForm'])->name('vincular-filhos.showVincularForm');
        Route::patch('vincular-filhos/{crianca}', [VincularFilhosController::class, 'update'])->name('vincular-filhos.update');
        
        Route::resource('classe-aluno', ClasseAlunoController::class);
    });
});




//rotas para login de mãe
Route::prefix('perfil/mae')->name('perfil.mae.')->group(function() {

    Route::get('login', [MaeLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [MaeLoginController::class, 'login'])->name('login.submit');
    Route::get('logout', [MaeLoginController::class, 'logout'])->name('logout');
    Route::get('registrar', [MaeLoginController::class, 'registroDeMae'])->name('registrar');
    Route::post('registrar', [MaeLoginController::class, 'store'])->name('store');
    
    
    //Route::get('index/{mae}', [PerfilMaeController::class, 'index'])->name('index')->middleware('auth:mae');
    
    Route::middleware('auth:mae')->group(function(){
        Route::get('show/{mae}', [PerfilMaeController::class, 'show'])->name('show');
        Route::get('edit/{mae}', [PerfilMaeController::class, 'edit'])->name('edit');
        Route::put('update/{mae}', [PerfilMaeController::class, 'update'])->name('update');
        Route::delete('destroy/{mae}', [PerfilMaeController::class, 'destroy'])->name('destroy');
        Route::patch('prole', [PerfilMaeController::class, 'prole'])->name('prole');
        Route::get('prole/create', [PerfilMaeController::class, 'proleCreate'])->name('prole.create');
        Route::post('prole/store', [PerfilMaeController::class, 'proleStore'])->name('prole.store');
        Route::get('prole/edit/{crianca}', [PerfilMaeController::class, 'proleEdit'])->name('prole.edit');
        Route::put('prole/update/{crianca}', [PerfilMaeController::class, 'proleUpdate'])->name('prole.update');
        Route::get('prole/show/{crianca}', [PerfilMaeController::class, 'proleShow'])->name('prole.show');
    });
});

//rotas para login de pai
Route::prefix('perfil/pai')->name('perfil.pai.')->group(function() {
    Route::get('registrar', [PaiLoginController::class, 'registroDePai'])->name('registrar');
    Route::post('registrar', [PaiLoginController::class, 'store'])->name('store');

    Route::get('login', [PaiLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [PaiLoginController::class, 'login'])->name('login.submit');
    Route::get('logout', [PaiLoginController::class, 'logout'])->name('logout');

    Route::middleware('auth:pai')->controller(PerfilPaiController::class)->group(function(){
        //rotas de pai
        Route::get('show/{pai}', 'show')->name('show');
        Route::get('edit/{pai}', 'edit')->name('edit');
        Route::put('update/{pai}', 'update')->name('update');
        Route::delete('destroy/{pai}', 'destroy')->name('destroy');
        
        //rotas de filhos
        Route::patch('prole', 'prole')->name('prole');
        Route::get('prole/create', 'proleCreate')->name('prole.create');
        Route::post('prole/store', 'proleStore')->name('prole.store');
        Route::get('prole/edit/{crianca}', 'proleEdit')->name('prole.edit');
        Route::put('prole/update/{crianca}', 'proleUpdate')->name('prole.update');
        Route::get('prole/show/{crianca}', 'proleShow')->name('prole.show');
    });
});

Route::prefix('perfil/coordenador')->name('perfil.coordenador.')->group(function() {
    Route::get('login', [CoordenadorLoginController::class, 'login'])->name('login');
    Route::post('login', [CoordenadorLoginController::class, 'autenticar'])->name('login.submit');
    Route::get('logout', [CoordenadorLoginController::class, 'logout'])->name('logout');

    Route::middleware('auth:coordenador')->controller(PerfilCoordenadorController::class)->group(function(){
        Route::get('show/{coordenador}', 'show')->name('show');
        Route::get('edit/{coordenador}', 'edit')->name('edit');
        Route::put('update/{coordenador}', 'update')->name('update');
        Route::delete('destroy/{coordenador}', 'destroy')->name('destroy');

        //rotas para professor
        Route::get('/{coordenador}/prof-create/', 'professorCreate')->name('professor.create');
        Route::post('/{coordenador}/prof-store', 'professorStore')->name('professor.store');
        Route::get('/{coordenador}/prof-show/{professor}', 'professorShow')->name('professor.show');
        Route::get('/{coordenador}/prof-edit/{professor}', 'professorEdit')->name('professor.edit');
        Route::patch('/{coordenador}/prof-update/{professor}', 'professorUpdate')->name('professor.update');

        //rotas para igreja
        Route::get('/{coordenador}/igreja/show/{igreja}', 'igrejaShow')->name('igreja.show');

        //rotas para classe de alunos (turmas)
        Route::get('/igreja/{igreja}/classe/{classeAluno}', 'classeShow')->name('igreja.classe.show');
    });
});

require __DIR__.'/auth.php';
