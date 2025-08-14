<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\AulaController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\HorarioController;

Route::get('/', function () {
    return redirect()->route('materias.index');
});

// Rutas de autenticación (si las necesitas)
//Auth::routes();

// Rutas para Carreras
Route::resource('carreras', CarreraController::class)->except(['show']);
Route::get('carreras/{carrera}', [CarreraController::class, 'show'])
    ->name('carreras.show')
    ->where('carrera', '[0-9]+');

// Rutas para Estudiantes
Route::resource('estudiantes', EstudianteController::class);
Route::post('estudiantes/verificar-ci', [EstudianteController::class, 'verificarCi'])
    ->name('estudiantes.verificar-ci');

// Rutas para Docentes
Route::resource('docentes', DocenteController::class);
Route::post('docentes/verificar-ci', [DocenteController::class, 'verificarCi'])
    ->name('docentes.verificar-ci');

// Rutas para Materias
Route::resource('materias', MateriaController::class);
Route::post('materias/{materia}/horarios', [MateriaController::class, 'storeHorario'])
    ->name('materias.horarios.store');

// Rutas para Aulas
Route::resource('aulas', AulaController::class);

// Rutas para Inscripciones
Route::resource('inscripciones', InscripcionController::class)->except(['edit', 'update']);
Route::post('inscripciones/verificar', [InscripcionController::class, 'verificarInscripcion'])
    ->name('inscripciones.verificar');

// Rutas para Horarios
Route::resource('horarios', HorarioController::class)->except(['index', 'create', 'show']);

// Ruta para el dashboard (si es necesario)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');
// ...existing code...
Route::get('estudiantes/{estudiante}/qr', [EstudianteController::class, 'qr'])->name('estudiantes.qr');

Route::get('materias/{materia}/qr', [MateriaController::class, 'qr'])->name('materias.qr');
Route::get('docentes/{docente}/qr', [DocenteController::class, 'qr'])->name('docentes.qr');
Route::get('aulas/{aula}/qr', [AulaController::class, 'qr'])->name('aulas.qr');
Route::get('carreras/{carrera}/qr', [CarreraController::class, 'qr'])->name('carreras.qr');
Route::get('inscripciones/{inscripcion}/qr', [InscripcionController::class, 'qr'])->name('inscripciones.qr');
