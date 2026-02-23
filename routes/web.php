<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    PrincipalController, SobreNosController, ContatoController, 
    LoginController, ClienteController, FornecedorController, ProdutoController
};

// Rotas Site Principal
Route::get('/', [PrincipalController::class, 'index'])->name('site.index');
Route::get('/sobrenos', [SobreNosController::class, 'index'])->name('site.sobrenos');
Route::get('/contato', [ContatoController::class, 'index'])->name('site.contato');
Route::get('/login', [LoginController::class, 'index'])->name('site.login');

// Grupo com Prefixo /app
Route::prefix('app')->group(function() {
    Route::get('/clientes', [ClienteController::class, 'index'])->name('app.clientes');
    
    // Fornecedores com parâmetros obrigatórios
    Route::get('/fornecedores/{nome}/{status}/{categoria}', [FornecedorController::class, 'index'])->name('app.fornecedores');
    
    // Produtos com parâmetros opcionais
    Route::get('/produtos/{nome?}/{preco?}', [ProdutoController::class, 'index'])->name('app.produtos');
});