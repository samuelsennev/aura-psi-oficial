<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Web\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', [PageController::class, 'psychologistListPage'])->name('web.listaPsi');
// Route::get('/psi/{crp}', [PageController::class, 'psychologistPage'])->name('web.getPsi');

Route::middleware(['auth', 'auth.basic', 'auth.session'])->group(function () {
    Route::get('/home', [PageController::class, 'home'])->name('web.home');

    Route::get('/', [PageController::class, 'agenda'])->name('web.agenda');

    Route::prefix('pacientes')->group(function() {
        Route::get('/', [PageController::class, 'pacientes'])->name('web.pacientes');
        Route::get('/{id}', [PageController::class, 'paciente'])->name('web.paciente');
        Route::get('/{id_paciente}/sessao/{id_sessao}', [PageController::class, 'sessao'])->name('web.pacientes.sessao');
    });

    Route::get('/financeiro', [PageController::class, 'financeiro'])->name('web.financeiro');

    Route::prefix('/ferramentas')->group(function () {
        Route::get('/', [PageController::class, 'store'])->name('web.store');
        Route::get('/minhas', [PageController::class, 'minhasFerramentas'])->name('web.minhasFerramentas');

        // Route::get('/agenda', [PageController::class, 'agenda'])->name('web.agenda');

        // Route::prefix('pacientes')->group(function() {
        //     Route::get('/', [PageController::class, 'pacientes'])->name('web.pacientes');
        //     Route::get('/{id}', [PageController::class, 'paciente'])->name('web.paciente');
        //     Route::get('/{id_paciente}/sessao/{id_sessao}', [PageController::class, 'sessao'])->name('web.pacientes.sessao');
        // });

        // Route::get('/financeiro', [PageController::class, 'financeiro'])->name('web.financeiro');
    });
});

