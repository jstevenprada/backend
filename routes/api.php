<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\OgaController;
use App\Http\Controllers\DiaNoLaboralController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\FormatoController;
use App\Http\Controllers\RecordatorioController;
use App\Http\Controllers\AbonoController;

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

// Formatos
Route::get('/generar-pdf', [FormatoController::class, 'generarPDF']);

Route::group(['middleware' => ['auth:api']], function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/test', [AuthController::class, 'test']);

    // User
    Route::get('/getUsers', [UserController::class, 'getUsers']);
    Route::put('/updateUser', [UserController::class, 'updateUser']);
    Route::delete('/deleteUser', [UserController::class, 'deleteUser']);
    Route::put('/updatePassword', [UserController::class, 'updatePassword']);

    // Perfil
    Route::get('/getPerfiles', [PerfilController::class, 'getPerfiles']);

    // Pacientes
    Route::get('/getPacientes', [PacienteController::class, 'getPacientes']);
    Route::post('/detail', [PacienteController::class, 'detail']);
    Route::post('/savePaciente', [PacienteController::class, 'savePaciente']);
    Route::put('/updatePaciente', [PacienteController::class, 'updatePaciente']);
    Route::post('/setOrtodoncia', [PacienteController::class, 'setOrtodoncia']);
    Route::post('/setParticular', [PacienteController::class, 'setParticular']);

    // Día no laboral
    Route::get('/getDiasNoLaborales', [DiaNoLaboralController::class, 'getDiasNoLaborales']);
    Route::post('/saveDiaNoLaboral', [DiaNoLaboralController::class, 'saveDiaNoLaboral']);
    Route::put('/updateDiaNoLaboral', [DiaNoLaboralController::class, 'updateDiaNoLaboral']);
    Route::post('/deleteDiaNoLaboral', [DiaNoLaboralController::class, 'deleteDiaNoLaboral']);

    // Citas
    Route::get('/getCitas', [CitaController::class, 'getCitas']);
    Route::get('/getCalendar', [CitaController::class, 'getCalendar']);
    Route::post('/saveCita', [CitaController::class, 'saveCita']);
    Route::put('/updateCita', [CitaController::class, 'updateCita']);
    Route::post('/setAsistencia', [CitaController::class, 'setAsistencia']);
    Route::post('/detailCita', [CitaController::class, 'detailCita']);
    Route::get('/getTotalCitas', [CitaController::class, 'getTotalCitas']);

    // Recordatorios
    Route::get('/getRecordatorios', [RecordatorioController::class, 'getRecordatorios']);
    Route::post('/saveRecordatorio', [RecordatorioController::class, 'saveRecordatorio']);
    Route::put('/updateRecordatorio', [RecordatorioController::class, 'updateRecordatorio']);
    Route::post('/deleteRecordatorio', [RecordatorioController::class, 'deleteRecordatorio']);
    Route::get('/getTotalRecordatorios', [RecordatorioController::class, 'getTotalRecordatorios']);

    // Oga
    Route::get('/getOgas', [OgaController::class, 'getOgas']);
    Route::post('/saveOga', [OgaController::class, 'saveOga']);
    Route::put('/updateOga', [OgaController::class, 'updateOga']);

    // Abonos
    Route::get('/getAbonos', [AbonoController::class, 'getAbonos']);
    Route::post('/saveAbono', [AbonoController::class, 'saveAbono']);
    Route::put('/updateAbono', [AbonoController::class, 'updateAbono']);
});
