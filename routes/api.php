<?php

use App\Http\Controllers\Admin\Api\AdminController;
use App\Http\Controllers\Api\AgendaController;
use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Api\FinanceiroController;
use App\Http\Controllers\Api\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/lista-de-espera/entrar', [PageController::class, 'store'])->name('api.lista-de-espera.entrar');

Route::middleware(['admin'])->group(function() {
    Route::prefix('/admin')->group(function () {
        Route::post('/adicionar', [AdminController::class, 'storeAdmin'])->name('api.add.admin');

        Route::prefix('/psicologos')->group(function () {
            Route::post('/buscar', [AdminController::class, 'searchPsi'])->name('api.search.psi');
            Route::delete('/{user_id}/excluir', [AdminController::class, 'deleteUser'])->name('api.delete.user');
            // Route::put('/{id_admin}/atualizar', [AdminController::class, 'updateAdmin'])->name('api.update.admin');
            Route::put('/{user_id}/suspender', [AdminController::class, 'suspenderPsi'])->name('api.suspender.user');
        });

        Route::prefix('/sessoes')->group(function () {
            Route::put('/{id_sessao}/atualizar/status', [AdminController::class, 'updateStatusSessao'])->name('api.admin.update.sessao.status');
        });

        Route::prefix('/pagamentos')->group(function () {
            Route::put('/{id_pagamento}/atualizar/status', [AdminController::class, 'updateStatusPagamento'])->name('api.admin.update.pagamento.status');
        });
    });
});

Route::middleware(['auth'])->group(function () {
    Route::prefix('/paciente')->group(function () {
        Route::post('/adicionar', [PacienteController::class, 'storePaciente'])->name('api.add.paciente');
        Route::put('/{id_paciente}/atualizar', [PacienteController::class, 'updatePaciente'])->name('api.update.paciente');
        Route::delete('/{id_paciente}/excluir', [PacienteController::class, 'deletePaciente'])->name('api.delete.paciente');
    });

    Route::prefix('/painel')->group(function () {
        Route::put('/paciente/{id_paciente}/sessao/{id_sessao}/adicionar/frequencia', [PacienteController::class, 'storeFrequencia'])->name('api.add.frequencia');
        Route::put('/{id_paciente}/atualizar/automacao', [PacienteController::class, 'adicionarPacienteNaAutomacao'])->name('api.update.paciente.automacao');

        Route::put('/paciente/{id_paciente}/sessao/{id_sessao}/atualizar', [PacienteController::class, 'updateSessao'])->name('api.update.sessao');
    });
});
