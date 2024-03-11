<?php

use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Api\PsychologistController;
use App\Models\Psychologist;
use Illuminate\Http\Request;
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

// Route::get('/psychologists', [PsychologistController::class, 'me'])->name('api.getPsy');
// Route::get('/search-psy', [PsychologistController::class, 'searchPsy'])->name('api.search');

Route::middleware(['auth'])->group(function () {
    Route::prefix('/paciente')->group(function () {
        Route::post('/adicionar', [PacienteController::class, 'storePaciente'])->name('api.add.paciente');
        Route::put('/{id_paciente}/atualizar', [PacienteController::class, 'updatePaciente'])->name('api.update.paciente');
        Route::delete('/{id_paciente}/excluir', [PacienteController::class, 'deletePaciente'])->name('api.delete.paciente');

        // Rotas - Anotação
        Route::post('/{id_paciente}/adicionar/anotacao', [PacienteController::class, 'storeAnotacao'])->name('api.add.anotacao');
        Route::put('/atualizar/anotacao/{id_anotacao}', [PacienteController::class, 'updateAnotacao'])->name('api.update.anotacao');
        Route::delete('/excluir/anotacao/{id_anotacao}', [PacienteController::class, 'destroyAnotacao'])->name('api.destroy.anotacao');
    });
});
