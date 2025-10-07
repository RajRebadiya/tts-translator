<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TranslationController;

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

Route::get('/', [TranslationController::class, 'index'])->name('home');
Route::post('/translate', [TranslationController::class, 'translate'])->name('translate');
Route::get('/history', [TranslationController::class, 'history'])->name('history');
Route::get('/download/{id}', [TranslationController::class, 'download'])->name('download');
Route::delete('/translation/{id}', [TranslationController::class, 'delete'])->name('translation.delete');