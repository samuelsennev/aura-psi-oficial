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

Route::post('/lista-de-espera/entrar', [PageController::class, 'storeInteressados'])->name('api.lista-de-espera.entrar');

Route::middleware(['admin'])->group(function() {
    Route::prefix('/admin')->group(function () {
        Route::post('/adicionar', [AdminController::class, 'storeAdmin'])->name('api.add.admin');
        Route::get('/download/audio/{transcription_id}', [AdminController::class, 'downloadAudio'])->name('api.admin.download.audio');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::post('/upload-audio', [PageController::class, 'uploadAudio'])->name('api.upload.audio');
});
