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
    Route::prefix('/agenda')->group(function (){
        Route::post('/adicionar', [AgendaController::class, 'storeCompromisso'])->name('api.add.compromisso');

        Route::get('/get/{codigo_compromisso}', [AgendaController::class, 'getCompromisso'])->name('api.get.compromisso');
        Route::get('/diario/{dia}', [AgendaController::class, 'getCompromissosDiarios'])->name('api.get.diario');
        Route::put('/{codigo_compromisso}/atualizar', [AgendaController::class, 'updateCompromisso'])->name('api.update.compromisso');
        Route::delete('/{codigo_compromisso}/excluir', [AgendaController::class, 'deleteCompromisso'])->name('api.delete.compromisso');

        Route::get('/verificar-compromissos', [AgendaController::class, 'verificarQuantidade'])->name('api.check.compromissos');
        Route::post('/gerar-compromissos', [AgendaController::class, 'createNewCompromissos'])->name('api.create.compromissos');
    });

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

    Route::prefix('/financeiro')->group(function () {
        // Entradas
        Route::post('/entrada/adicionar', [FinanceiroController::class, 'storeEntrada'])->name('api.financeiro.add.entrada');
        Route::put('/entrada/{id_entrada}/atualizar', [FinanceiroController::class, 'updateEntrada'])->name('api.financeiro.update.entrada');
        Route::delete('/entrada/{id_entrada}/excluir', [FinanceiroController::class, 'deleteEntrada'])->name('api.financeiro.delete.entrada');

        // Saídas
        Route::post('/saida/adicionar', [FinanceiroController::class, 'storeSaida'])->name('api.financeiro.add.saida');
        Route::put('/saida/{id_saida}/atualizar', [FinanceiroController::class, 'updateSaida'])->name('api.financeiro.update.saida');
        Route::delete('/saida/{id_saida}/excluir', [FinanceiroController::class, 'deleteSaida'])->name('api.financeiro.delete.saida');

        // Visão Geral
        Route::get('/visao-geral/{start}-{end}', [FinanceiroController::class, 'getDadosVisaoGeral'])->name('api.financeiro.get.visaoGeral');

        // Filtrar dados
        Route::get('filtrar/{data_inicial}/{data_final}', [FinanceiroController::class, 'filtrarDados'])->name('api.financeiro.filtrarRegistros');
    });
});
