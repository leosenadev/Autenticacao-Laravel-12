<?php

use App\Http\Controllers\AutenticaUsuariosController;
use Illuminate\Support\Facades\Route;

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

Route::get('/login/{erro?}',[AutenticaUsuariosController::class,'index'])->name('login.index');
Route::post('/login',[AutenticaUsuariosController::class,'autenticar'])->name('login.autenticar');
Route::get('/app',[AutenticaUsuariosController::class,'acesso'])->name('app.acesso');
Route::get('/sair',[AutenticaUsuariosController::class,'sair'])->name('app.sair');