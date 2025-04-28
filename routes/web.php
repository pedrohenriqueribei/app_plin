<?php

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
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//rotas principais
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

require __DIR__.'/auth.php';
