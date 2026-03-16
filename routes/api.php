<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RelatorioAssincronoController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rotas da API de Relatórios Assíncronos
Route::prefix('relatorios')->name('api.relatorios.')->group(function () {
    
    // Solicitar geração de relatório
    Route::post('/solicitar', [RelatorioAssincronoController::class, 'solicitarRelatorio'])
        ->name('solicitar');
    
    // Consultar status de uma solicitação
    Route::get('/status/{id}', [RelatorioAssincronoController::class, 'consultarStatus'])
        ->name('status');
    
    // Listar todas as solicitações
    Route::get('/solicitacoes', [RelatorioAssincronoController::class, 'listarSolicitacoes'])
        ->name('solicitacoes');
    
    // Download de relatório gerado
    Route::get('/download/{id}', [RelatorioAssincronoController::class, 'downloadRelatorio'])
        ->name('download');
    
    // Cancelar solicitação
    Route::delete('/cancelar/{id}', [RelatorioAssincronoController::class, 'cancelarSolicitacao'])
        ->name('cancelar');
    
    // Estatísticas dos relatórios
    Route::get('/estatisticas', [RelatorioAssincronoController::class, 'estatisticas'])
        ->name('estatisticas');
    
    // Listar turmas disponíveis
    Route::get('/turmas', [RelatorioAssincronoController::class, 'listarTurmas'])
        ->name('turmas');
});
