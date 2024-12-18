<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\OgaController;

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

Route::post('/login', [AuthController::class, 'login']);
Route::post('/refresh', [AuthController::class, 'refreshToken']);
Route::post('/recovery', [UserController::class, 'recovery']);

Route::group(['middleware' => ['auth:api']], function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/test', [AuthController::class, 'test']);

    // User
    Route::get('/getUsers', [UserController::class, 'getUsers']);
    Route::put('/updateUser', [UserController::class, 'updateUser']);
    Route::delete('/deleteUser', [UserController::class, 'deleteUser']);

    // Perfil
    Route::get('/getPerfiles', [PerfilController::class, 'getPerfiles']);

    // Pacientes
    Route::get('/getPacientes', [PacienteController::class, 'getPacientes']);
    Route::post('/detail', [PacienteController::class, 'detail']);
    Route::post('/savePaciente', [PacienteController::class, 'savePaciente']);
    Route::put('/updatePaciente', [PacienteController::class, 'updatePaciente']);
    Route::post('/setOrtodoncia', [PacienteController::class, 'setOrtodoncia']);

    // Oga
    Route::get('/getOgas', [OgaController::class, 'getOgas']);
});
