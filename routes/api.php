<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\AuthController;

// ----------------------
// Rutas públicas
// ----------------------
Route::prefix('articles')->group(function () {
    Route::get('', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('{article}', [ArticleController::class, 'show'])->name('articles.show');
});

// ----------------------
// Rutas protegidas con Sanctum
// ----------------------
Route::middleware('auth:sanctum')->prefix('articles')->group(function () {
    Route::post('', [ArticleController::class, 'store'])->name('articles.store');
    Route::put('{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::patch('{article}', [ArticleController::class, 'update'])->name('articles.patch');
    Route::patch('{article}/deactivate', [ArticleController::class, 'deactivate'])->name('articles.deactivate');
    Route::put('{article}/activate', [ArticleController::class, 'activate'])->name('articles.activate');
    Route::delete('{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
});


// ----------------------
// Rutas de autenticación
// ----------------------
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum')->name('auth.logout');
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum')->name('auth.user');

