<?php

use App\Http\Controllers\Admin\Web\AdminController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Web\PageController;
use App\Http\Controllers\Api\PageController as ApiPageController;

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
    Route::prefix('/admin')->group(function() {
        Route::get('/', [AdminController::class, 'index'])->name('web.admin');
        Route::get('/transcricoes', [AdminController::class, 'transcricoes'])->name('web.admin.transcricoes');
        Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('web.admin.users');
    });
});

Route::middleware(['auth', 'auth.basic', 'auth.session'])->group(function () {
    Route::prefix('/')->group(function() {
        Route::get('/', [PageController::class, 'home'])->name('web.home');
        Route::post('/audios', [ApiPageController::class, 'uploadAudio'])->name('audios.store');
        // Route::get('/meus-resumos-de-caso', [PageController::class, 'resumos'])->name('web.resumos');
    });
});

