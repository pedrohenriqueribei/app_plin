<?php

/*
 |--------------------------------------------------------------------------
 | ROTA DO NOVO DASHBOARD
 |--------------------------------------------------------------------------
 | Cole esta linha dentro do seu grupo de rotas admin existente
 | (provavelmente em routes/web.php ou routes/admin.php).
 |
 | Ela substitui (ou complementa) a rota antiga `admin.dashboard`.
 */

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:user_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
