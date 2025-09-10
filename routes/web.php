<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ObraController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\ComposicaoController;
use App\Http\Controllers\OrcamentoController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// TODAS AS NOSSAS ROTAS PROTEGIDAS VOLTAM PARA UM ÚNICO GRUPO
Route::middleware('auth')->group(function () {
    // Rotas do Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rota da página de planos
    Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');

    // --- NOVA ROTA PARA O PDF ---
    Route::get('/orcamentos/{orcamento}/pdf', [OrcamentoController::class, 'gerarPdf'])->name('orcamentos.pdf');

    // --- NOVA ROTA PARA ATUALIZAR STATUS DO ORÇAMENTO ---
    Route::post('/orcamentos/{orcamento}/status', [OrcamentoController::class, 'updateStatus'])->name('orcamentos.updateStatus');

    // Rotas dos nossos Módulos
    Route::resource('/clientes', ClienteController::class);
    Route::resource('/obras', ObraController::class);
    Route::resource('/insumos', InsumoController::class);
    Route::resource('composicoes', ComposicaoController::class)->parameter('composicoes', 'composicao');
    Route::resource('/orcamentos', OrcamentoController::class);
});


require __DIR__ . '/auth.php';