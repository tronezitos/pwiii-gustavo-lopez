<?php

use App\Http\Controllers\Admin\AdminCardController;
use App\Http\Controllers\Admin\AdminSessionController;
use App\Http\Controllers\CardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CardController::class, 'home'])->name('home');
Route::get('/cartas', [CardController::class, 'index'])->name('cards.index');
Route::get('/cartas/{card}', [CardController::class, 'show'])->name('cards.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminSessionController::class, 'create'])->name('login');
    Route::post('/login', [AdminSessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::post('/logout', [AdminSessionController::class, 'destroy'])->name('logout');
    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [AdminCardController::class, 'index'])->name('cards.index');
        Route::get('/cartas/nova', [AdminCardController::class, 'create'])->name('cards.create');
        Route::post('/cartas', [AdminCardController::class, 'store'])->name('cards.store');
        Route::get('/cartas/{card}/editar', [AdminCardController::class, 'edit'])->name('cards.edit');
        Route::put('/cartas/{card}', [AdminCardController::class, 'update'])->name('cards.update');
        Route::delete('/cartas/{card}', [AdminCardController::class, 'destroy'])->name('cards.destroy');
        Route::post('/sincronizar', [AdminCardController::class, 'sync'])->name('sync');
    });
});
