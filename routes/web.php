<?php

use App\Http\Controllers\Admin\Web\AdminController;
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
Route::get('/sobre', [PageController::class, 'sobre'])->name('web.sobre');

Route::middleware(['admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('web.admin');
    Route::get('/admin/sessoes', [AdminController::class, 'sessoes'])->name('web.admin.sessoes');
    Route::get('/admin/pagamentos', [AdminController::class, 'pagamentos'])->name('web.admin.pagamentos');
    Route::get('/admin/psicologos', [AdminController::class, 'psicologos'])->name('web.admin.psicologos');
});

Route::middleware(['auth', 'auth.basic', 'auth.session'])->group(function () {
    Route::prefix('/')->group(function() {
        Route::get('/', [PageController::class, 'home'])->name('web.home');
        Route::get('/meus-pacientes', [PageController::class, 'pacientes'])->name('web.pacientes');
        Route::get('/{id}', [PageController::class, 'paciente'])->name('web.paciente');
        Route::get('/{id_paciente}/sessao/{id_sessao}', [PageController::class, 'sessao'])->name('web.pacientes.sessao');
    });
});

