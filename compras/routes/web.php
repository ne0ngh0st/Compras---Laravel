<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {

    // ── Admin: Utilizadores ──────────────────────────────────────────────────
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // ── Produtos (placeholder — Fase 2) ─────────────────────────────────────
    Route::prefix('produtos')->name('produtos.')->group(function () {
        Route::get('/', fn () => view('placeholder', ['modulo' => 'Produtos']))->name('index');
    });

    // ── Pedidos (placeholder — Fase 3) ──────────────────────────────────────
    Route::prefix('pedidos')->name('pedidos.')->group(function () {
        Route::get('/', fn () => view('placeholder', ['modulo' => 'Pedidos']))->name('index');
    });

    // ── Fornecedores (placeholder — Fase 2) ─────────────────────────────────
    Route::prefix('fornecedores')->name('fornecedores.')->group(function () {
        Route::get('/', fn () => view('placeholder', ['modulo' => 'Fornecedores']))->name('index');
    });

    // ── Relatórios (placeholder — Fase 4) ───────────────────────────────────
    Route::prefix('relatorios')->name('relatorios.')->group(function () {
        Route::get('/', fn () => view('placeholder', ['modulo' => 'Relatórios']))->name('index');
    });
});

// ── Perfil ───────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
