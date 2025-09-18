<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ForgotPasswordController;

use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\AdminUsuarioController;
use App\Http\Controllers\AdminCoordiController;
use App\Http\Controllers\AdminEstudiController;

use App\Http\Controllers\TorneoController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\JugadorController;

use App\Http\Controllers\GrupoController;
use App\Http\Controllers\JornadaController;
use App\Http\Controllers\PartidoController;
use App\Http\Controllers\GeneradorTorneoController;

use App\Http\Controllers\ReporteController;

use App\Http\Controllers\ExcelImportController;
use App\Http\Controllers\ExpedienteController;

Route::get('/', function () {
    return view('welcome');
});

// Autenticación
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->name('logout');
});

// Registro
Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});

// Restablecer contraseña
Route::controller(ForgotPasswordController::class)->group(function () {
    Route::get('/forgot-password', 'showLinkRequestForm')->name('password.request');
    Route::post('/forgot-password', 'sendResetLinkEmail')->name('password.email');
    Route::get('/reset-password/{token}', 'showResetForm')->name('password.reset');
    Route::post('/reset-password', 'reset')->name('password.update');
});

// Rutas protegidas
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Dashboards
    Route::middleware(['role:Administrador'])->get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::middleware(['role:Coordinador'])->get('/coordinator/dashboard', fn() => view('coordinator.dashboard'))->name('coordinator.dashboard');
    Route::middleware(['role:Estudiante'])->get('/student/dashboard', fn() => view('student.dashboard'))->name('student.dashboard');

    // Administración Usuarios
    Route::resource('admin/adminusuarios', AdminUsuarioController::class)->names('admin.adminusuarios');
    Route::get('admin/adminusuarios/export/pdf', [AdminUsuarioController::class, 'exportPdf'])->name('admin.adminusuarios.exportpdf');

    Route::resource('admin/admincoordi', AdminCoordiController::class)->names('admin.admincoordi');
    Route::get('admin/admincoordi/export/pdf', [AdminCoordiController::class, 'exportPdf'])->name('admin.admincoordi.exportpdf');

    Route::resource('admin/adminestudi', AdminEstudiController::class)->names('admin.adminestudi');
    Route::get('admin/adminestudi/export/pdf', [AdminEstudiController::class, 'exportPdf'])->name('admin.adminestudi.exportpdf');

    // Respaldos
    Route::view('/backup', 'index.bddrespaldo')->name('backup.page');
    Route::post('/backup-database', [DatabaseController::class, 'backup'])->name('backup.database');
    Route::view('/restore', 'index.bddrestauracion')->name('restore.page');
    Route::post('/restore-database', [DatabaseController::class, 'restore'])->name('restore.database');

    // Expedientes
    Route::prefix('expedientes')->group(function () {
        Route::get('upload', [ExcelImportController::class, 'create'])->name('expedientes.upload');
        Route::post('upload', [ExcelImportController::class, 'store'])->name('expedientes.upload.store');
        Route::get('buscar', [ExpedienteController::class, 'index'])->name('expedientes.buscar');
        Route::get('pdf', [ExpedienteController::class, 'pdf'])->name('expedientes.pdf');
    });

    // Importaciones
    Route::get('/importaciones', [ExcelImportController::class, 'index'])->name('importaciones.index');
    Route::post('/importaciones/{id}/reimportar', [ExcelImportController::class, 'reimportar'])->name('importaciones.reimportar');






    // CRUDS
    Route::resource('torneos', TorneoController::class);
    Route::get('torneos/export/pdf', [TorneoController::class, 'exportPdf'])->name('torneos.exportpdf');

    Route::resource('torneos.equipos', EquipoController::class);
    Route::get('torneos/{torneo}/equipos/export/pdf', [EquipoController::class, 'exportPdf'])->name('equipos.exportpdf');

    Route::resource('equipos.jugadores', JugadorController::class)->parameters(['jugadores' => 'jugador']);
    Route::get('equipos/{equipo}/jugadores/export/pdf', [JugadorController::class, 'exportPdf'])->name('jugadores.exportpdf');

    // GRUPOS - Nested resource dentro de torneos
    Route::resource('torneos.grupos', GrupoController::class);
    Route::get('torneos/{torneo}/grupos/export/pdf', [GrupoController::class, 'exportpdf'])->name('torneos.grupos.exportpdf');

    // Rutas adicionales para gestión de equipos en grupos
    Route::post('torneos/{torneo}/grupos/{grupo}/agregar-equipo', [GrupoController::class, 'agregarEquipo'])->name('torneos.grupos.agregar-equipo');
    Route::delete('torneos/{torneo}/grupos/{grupo}/equipos/{equipo}', [GrupoController::class, 'removerEquipo'])->name('torneos.grupos.remover-equipo');

    // PARTIDOS - Nested resource dentro de torneos
    Route::resource('torneos.partidos', PartidoController::class);
    Route::get('torneos/{torneo}/partidos/export/pdf', [PartidoController::class, 'exportpdf'])->name('torneos.partidos.exportpdf');





    // Rutas para gestión de partidos
    Route::get('torneos/{torneo}/partidos', [PartidoController::class, 'index'])->name('torneos.partidos.index');
    Route::get('torneos/{torneo}/partidos/create', [PartidoController::class, 'create'])->name('torneos.partidos.create');
    Route::post('torneos/{torneo}/partidos', [PartidoController::class, 'store'])->name('torneos.partidos.store');
    Route::get('torneos/{torneo}/partidos/{partido}', [PartidoController::class, 'show'])->name('torneos.partidos.show');
    Route::get('torneos/{torneo}/partidos/{partido}/edit', [PartidoController::class, 'edit'])->name('torneos.partidos.edit');
    Route::patch('torneos/{torneo}/partidos/{partido}', [PartidoController::class, 'update'])->name('torneos.partidos.update');
    Route::delete('torneos/{torneo}/partidos/{partido}', [PartidoController::class, 'destroy'])->name('torneos.partidos.destroy');


    // Rutas para registro de resultados por deporte
    Route::get('torneos/{torneo}/partidos/{partido}/resultado', [PartidoController::class, 'registrarResultado'])->name('torneos.partidos.registrar-resultado');
    Route::patch('torneos/{torneo}/partidos/{partido}/resultado/futbol', [PartidoController::class, 'guardarResultadoFutbol'])->name('torneos.partidos.guardar-resultado-futbol');
    Route::patch('torneos/{torneo}/partidos/{partido}/resultado/basquetbol', [PartidoController::class, 'guardarResultadoBasquetbol'])->name('torneos.partidos.guardar-resultado-basquetbol');
    Route::patch('torneos/{torneo}/partidos/{partido}/resultado/voleibol', [PartidoController::class, 'guardarResultadoVoleibol'])->name('torneos.partidos.guardar-resultado-voleibol');
    Route::get('torneos/{torneo}/partidos/{partido}/editar-resultado', [PartidoController::class, 'editarResultado'])->name('torneos.partidos.editar-resultado');
    Route::patch('torneos/{torneo}/partidos/{partido}/actualizar-resultado', [PartidoController::class, 'actualizarResultado'])->name('torneos.partidos.actualizar-resultado');


    // Rutas de gestión detallada de resultados

    Route::get('torneos/{torneo}/partidos/{partido}/registrar-puntos', [PartidoController::class, 'registrarPuntos'])->name('torneos.partidos.registrar-puntos');
    Route::post('torneos/{torneo}/partidos/{partido}/guardar-punto', [PartidoController::class, 'guardarPunto'])->name('torneos.partidos.guardar-punto');
    Route::delete('torneos/{torneo}/partidos/{partido}/puntos/{punto}', [PartidoController::class, 'eliminarPunto'])->name('torneos.partidos.eliminar-punto');

    Route::get('torneos/{torneo}/partidos/{partido}/registrar-goles', [PartidoController::class, 'registrarGoles'])->name('torneos.partidos.registrar-goles');
    Route::post('torneos/{torneo}/partidos/{partido}/guardar-gol', [PartidoController::class, 'guardarGol'])->name('torneos.partidos.guardar-gol');
    Route::delete('torneos/{torneo}/partidos/{partido}/goles/{gol}', [PartidoController::class, 'eliminarGol'])->name('torneos.partidos.eliminar-gol');
    Route::post('torneos/{torneo}/partidos/{partido}/actualizar-marcador', [PartidoController::class, 'actualizarMarcador'])->name('torneos.partidos.actualizar-marcador');
    
    
    // Rutas para asistencias (pases de gol/punto)
    Route::get('torneos/{torneo}/partidos/{partido}/registrar-asistencias', [PartidoController::class, 'registrarAsistencias'])->name('torneos.partidos.registrar-asistencias');
    Route::post('torneos/{torneo}/partidos/{partido}/guardar-asistencias', [PartidoController::class, 'guardarAsistencias'])->name('torneos.partidos.guardar-asistencias');
    Route::post('torneos/{torneo}/partidos/{partido}/guardar-asistencia', [PartidoController::class, 'guardarAsistencia'])->name('torneos.partidos.guardar-asistencia');
    Route::delete('torneos/{torneo}/partidos/{partido}/asistencias/{asistencia}', [PartidoController::class, 'eliminarAsistencia'])->name('torneos.partidos.eliminar-asistencia');


    Route::get('torneos/{torneo}/partidos/{partido}/registrar-incidentes', [PartidoController::class, 'registrarIncidentes'])->name('torneos.partidos.registrar-incidentes');
    Route::post('torneos/{torneo}/partidos/{partido}/guardar-incidente', [PartidoController::class, 'guardarIncidente'])->name('torneos.partidos.guardar-incidente');
    Route::delete('torneos/{torneo}/partidos/{partido}/incidentes/{incidente}', [PartidoController::class, 'eliminarIncidente'])->name('torneos.partidos.eliminar-incidente');

    Route::get('api/equipos/{equipo}/jugadores', function($equipoId) {
    return \App\Models\Equipo::find($equipoId)->jugadores;
    });



    // Rutas para exportación
    Route::get('torneos/{torneo}/partidos/export/pdf', [PartidoController::class, 'exportPdf'])->name('torneos.partidos.exportpdf');
    Route::get('torneos/{torneo}/partidos/{partido}/cedula/pdf', [PartidoController::class, 'exportCedula'])->name('torneos.partidos.export-cedula');







    // GENERADOR DE TORNEOS
    Route::get('torneos/{torneo}/generador', [GeneradorTorneoController::class, 'mostrarGenerador'])->name('torneos.generador');
    Route::post('torneos/{torneo}/generar', [GeneradorTorneoController::class, 'generarTorneo'])->name('torneos.generar');

    // Ruta para exportar reporte de TODOS los grupos de un torneo
    Route::get('torneos/{torneo}/grupos/export/pdf', [GrupoController::class, 'exportpdf'])->name('torneos.grupos.exportpdf');

    // Ruta para exportar reporte de UN grupo específico
    Route::get('torneos/{torneo}/grupos/{grupo}/export/pdf', [GrupoController::class, 'exportGrupoPdf'])->name('torneos.grupos.exportgrupo');

    // JORNADAS - Nested resource dentro de torneos
    Route::resource('torneos.jornadas', JornadaController::class);
    Route::get('torneos/{torneo}/jornadas/export/pdf', [JornadaController::class, 'exportpdf'])->name('torneos.jornadas.exportpdf');

    // Ruta adicional para exportar jornada específica - CORREGIDA
    Route::get('torneos/{torneo}/jornadas/{jornada}/export/pdf', [JornadaController::class, 'exportJornadaPdf'])->name('torneos.jornadas.exportjornada');

        // JORNADAS - Nested resource dentro de torneos
    Route::resource('torneos.jornadas', JornadaController::class);
    Route::get('torneos/{torneo}/jornadas/export/pdf', [JornadaController::class, 'exportpdf'])->name('torneos.jornadas.exportpdf');

    // Ruta adicional para exportar jornada específica
    Route::get('torneos/{torneo}/jornadas/{jornada}/export/pdf', [JornadaController::class, 'exportJornadaPdf'])->name('torneos.jornadas.exportjornada');

    // Ruta adicional para exportar TODAS las jornadas con partidos
    Route::get('torneos/{torneo}/jornadas/export/todas', [JornadaController::class, 'exportTodasJornadas'])->name('torneos.jornadas.exporttodas');

    // Rutas para reportes PDF
    Route::group(['prefix' => 'torneos/{torneo}/reportes'], function () {
    Route::get('posiciones-pdf', [ReporteController::class, 'posicionesPdf'])->name('torneos.reportes.posiciones-pdf');
    Route::get('goleadores-pdf', [ReporteController::class, 'goleadoresPdf'])->name('torneos.reportes.goleadores-pdf');
    Route::get('puntuadores-pdf', [ReporteController::class, 'puntuadoresPdf'])->name('torneos.reportes.puntuadores-pdf');
    Route::get('asistencias-pdf', [ReporteController::class, 'asistenciasPdf'])->name('torneos.reportes.asistencias-pdf');
    });

    
});
