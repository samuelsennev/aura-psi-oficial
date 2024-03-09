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

Route::post('/adicionar-paciente', [PacienteController::class, 'store'])->name('api.add.paciente');
