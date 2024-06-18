<?php

use App\Http\Controllers\Admin\Api\AdminController;
use App\Http\Controllers\Api\AgendaController;
use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Api\FinanceiroController;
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

Route::middleware(['admin'])->group(function() {
    Route::prefix('/admin')->group(function () {
        Route::post('/adicionar', [AdminController::class, 'storeAdmin'])->name('api.add.admin');
        // Route::put('/{id_admin}/atualizar', [AdminController::class, 'updateAdmin'])->name('api.update.admin');
        // Route::delete('/{id_admin}/excluir', [AdminController::class, 'deleteAdmin'])->name('api.delete.admin');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::prefix('/paciente')->group(function () {
        Route::post('/adicionar', [PacienteController::class, 'storePaciente'])->name('api.add.paciente');
        Route::put('/{id_paciente}/atualizar', [PacienteController::class, 'updatePaciente'])->name('api.update.paciente');
        Route::post('/{id_paciente}/excluir', [PacienteController::class, 'deletePaciente'])->name('api.delete.paciente');

        // Anotação Geral
        Route::post('/{id_paciente}/adicionar/anotacao', [PacienteController::class, 'storeAnotacao'])->name('api.add.anotacao');
        Route::put('/atualizar/anotacao/{id_anotacao}', [PacienteController::class, 'updateAnotacao'])->name('api.update.anotacao');
        Route::delete('/excluir/anotacao/{id_anotacao}', [PacienteController::class, 'destroyAnotacao'])->name('api.delete.anotacao');

        // Sessão
        Route::post('/{id_paciente}/sessao/adicionar', [PacienteController::class, 'storeSessao'])->name('api.add.sessao');
        Route::put('/sessao/{id_sessao}/atualizar', [PacienteController::class, 'updateSessao'])->name('api.update.sessao');
        Route::delete('/sessao/{id_sessao}/excluir', [PacienteController::class, 'deleteSessao'])->name('api.delete.sessao');

        // Anotação das Sessões
        Route::post('/sessao/{id_sessao}/adicionar/anotacao', [PacienteController::class, 'storeAnotacaoSessao'])->name('api.add.anotacao.sessao');
        Route::put('/sessao/anotacao/{id_anotacao}/atualizar', [PacienteController::class, 'updateAnotacaoSessao'])->name('api.update.anotacao.sessao');
        Route::delete('/sessao/anotacao/{id_anotacao}/excluir', [PacienteController::class, 'deleteAnotacaoSessao'])->name('api.delete.anotacao.sessao');
    });
});
