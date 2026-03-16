<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RelatorioAcademicoController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



Route::resource('contacts', App\Http\Controllers\ContactController::class);

// Rotas de relatórios acadêmicos
Route::prefix('relatorios')->name('relatorios.')->group(function () {
    Route::get('/', [RelatorioAcademicoController::class, 'index'])->name('index');
    Route::get('/assincronos', function () {
        return view('relatorios.assincronos');
    })->name('assincronos');
    Route::get('/desempenho-turma', [RelatorioAcademicoController::class, 'desempenhoTurma'])->name('desempenho-turma');
    Route::get('/frequencia-alunos', [RelatorioAcademicoController::class, 'frequenciaAlunos'])->name('frequencia-alunos');
    Route::get('/notas-conceitos', [RelatorioAcademicoController::class, 'notasConceitos'])->name('notas-conceitos');
    Route::get('/professor-turmas', [RelatorioAcademicoController::class, 'professorTurmas'])->name('professor-turmas');
    Route::get('/status-avaliacoes', [RelatorioAcademicoController::class, 'statusAvaliacoes'])->name('status-avaliacoes');
    Route::get('/exportar-excel', [RelatorioAcademicoController::class, 'exportarExcel'])->name('exportar-excel');
});
