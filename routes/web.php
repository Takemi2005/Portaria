<?php

use App\Http\Controllers\AlunoController;
use App\Http\Controllers\AutorizacaoSaidaController;
use App\Http\Controllers\PortariaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('alunos', AlunoController::class);

    Route::get('/autorizacoes', [AutorizacaoSaidaController::class, 'index'])
        ->name('autorizacoes.index');

    Route::post('/solicitar-saida', [AutorizacaoSaidaController::class, 'solicitar'])
        ->name('solicitar.saida');

    Route::post('/aprovar-saida/{id}', [AutorizacaoSaidaController::class, 'aprovar'])
        ->name('aprovar.saida');

    Route::post('/rejeitar-saida/{id}', [AutorizacaoSaidaController::class, 'rejeitar'])
        ->name('rejeitar.saida');

    Route::get('/portaria', [PortariaController::class, 'index'])
        ->name('portaria.index');

    Route::get('/portaria/validar/{id?}', [PortariaController::class, 'validar'])
        ->name('validar.portaria');

    Route::post('/portaria/confirmar/{id}', [PortariaController::class, 'confirmarValidacao'])
        ->name('confirmar.validacao');

    Route::post('/portaria/qr-code', [PortariaController::class, 'validarQrCode'])
        ->name('validar.qrcode');
});

require __DIR__.'/auth.php';