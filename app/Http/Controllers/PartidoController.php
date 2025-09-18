<?php

namespace App\Http\Controllers;

use App\Models\Partido;
use App\Models\Torneo;
use App\Models\Jornada;
use App\Models\Grupo;
use App\Models\Equipo;
use App\Models\Gol;
use App\Models\Set;
use App\Models\Cuarto;
use App\Models\Incidente;
use App\Models\Asistencia;
use App\Models\Convocatoria;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PartidoController extends Controller
{
    public function index(Torneo $torneo)
    {
        $partidos = $torneo->partidos()
            ->with('equipoLocal', 'equipoVisitante', 'jornada', 'grupo')
            ->orderBy('fecha_partido')
            ->orderBy('hora_partido')
            ->get();
        
        return view('partidos.index', compact('partidos', 'torneo'));
    }

    public function create(Torneo $torneo)
    {
        $jornadas = $torneo->jornadas;
        $grupos = $torneo->grupos;
        $equipos = $torneo->equipos;
        
        return view('partidos.create', compact('torneo', 'jornadas', 'grupos', 'equipos'));
    }

    public function store(Request $request, Torneo $torneo)
    {
        $data = $request->validate([
            'jornada_id' => 'required|exists:jornadas,id',
            'equipo_local_id' => 'required|exists:equipos,id',
            'equipo_visitante_id' => 'required|exists:equipos,id|different:equipo_local_id',
            'grupo_id' => 'nullable|exists:grupos,id',
            'fecha_partido' => 'required|date',
            'hora_partido' => 'required',
            'cancha' => 'nullable|string|max:255',
            'status' => 'required|string|in:Programado,En Curso,Finalizado,Suspendido,Aplazado'
        ]);

        $data['torneo_id'] = $torneo->id;

        $torneo->partidos()->create($data);

        return redirect()->route('torneos.partidos.index', $torneo)
                        ->with('success', 'Partido creado correctamente.');
    }

    public function show(Torneo $torneo, Partido $partido)
    {
        $partido->load([
            'equipoLocal.jugadores', 
            'equipoVisitante.jugadores',
            'goles.jugador', 
            'sets', 
            'cuartos',
            'incidentes.jugador',
            'asistencias.jugador',
            'convocatorias.jugador'
        ]);
        
        return view('partidos.show', compact('partido', 'torneo'));
    }

    public function edit(Torneo $torneo, Partido $partido)
    {
        $jornadas = $torneo->jornadas;
        $grupos = $torneo->grupos;
        $equipos = $torneo->equipos;
        
        return view('partidos.edit', compact('partido', 'torneo', 'jornadas', 'grupos', 'equipos'));
    }

    public function update(Request $request, Torneo $torneo, Partido $partido)
    {
        $data = $request->validate([
            'jornada_id' => 'required|exists:jornadas,id',
            'equipo_local_id' => 'required|exists:equipos,id',
            'equipo_visitante_id' => 'required|exists:equipos,id|different:equipo_local_id',
            'grupo_id' => 'nullable|exists:grupos,id',
            'fecha_partido' => 'required|date',
            'hora_partido' => 'required',
            'cancha' => 'nullable|string|max:255',
            'status' => 'required|string|in:Programado,En Curso,Finalizado,Suspendido,Aplazado'
        ]);

        $partido->update($data);

        return redirect()->route('torneos.partidos.index', $torneo)
                        ->with('success', 'Partido actualizado correctamente.');
    }

    public function destroy(Torneo $torneo, Partido $partido)
    {
        $partido->delete();

        return redirect()->route('torneos.partidos.index', $torneo)
                        ->with('success', 'Partido eliminado correctamente.');
    }

    // MÉTODOS PARA REGISTRAR RESULTADOS
    public function registrarResultado(Torneo $torneo, Partido $partido)
    {
        $deporte = $torneo->deporte_torneo;
        
        switch ($deporte) {
            case 'Fútbol':
                return view('partidos.resultado-futbol', compact('partido', 'torneo'));
            case 'Básquetbol':
                return view('partidos.resultado-basquetbol', compact('partido', 'torneo'));
            case 'Voleibol':
                return view('partidos.resultado-voleibol', compact('partido', 'torneo'));
        }
    }

    public function guardarResultadoFutbol(Request $request, Torneo $torneo, Partido $partido)
    {
        $data = $request->validate([
            'goles_local' => 'required|integer|min:0',
            'goles_visitante' => 'required|integer|min:0',
            'ganador_penales' => 'nullable|boolean',
            'observaciones' => 'nullable|string'
        ]);

        $partido->update($data + ['status' => 'Finalizado']);

        return redirect()->route('torneos.partidos.show', [$torneo, $partido])
                        ->with('success', 'Resultado registrado correctamente.');
    }

    public function guardarResultadoBasquetbol(Request $request, Torneo $torneo, Partido $partido)
    {
        $data = $request->validate([
            'puntos_local' => 'required|integer|min:0',
            'puntos_visitante' => 'required|integer|min:0',
            'observaciones' => 'nullable|string'
        ]);

        $partido->update($data + ['status' => 'Finalizado']);

        return redirect()->route('torneos.partidos.show', [$torneo, $partido])
                        ->with('success', 'Resultado registrado correctamente.');
    }

    public function guardarResultadoVoleibol(Request $request, Torneo $torneo, Partido $partido)
    {
        $data = $request->validate([
            'sets_local' => 'required|integer|min:0|max:5',
            'sets_visitante' => 'required|integer|min:0|max:5',
            'puntos_local' => 'required|integer|min:0',
            'puntos_visitante' => 'required|integer|min:0',
            'observaciones' => 'nullable|string'
        ]);

        $partido->update($data + ['status' => 'Finalizado']);

        return redirect()->route('torneos.partidos.show', [$torneo, $partido])
                        ->with('success', 'Resultado registrado correctamente.');
    }

    // EXPORTAR PDFs
    public function exportpdf(Torneo $torneo)
    {
        $partidos = $torneo->partidos()->with('equipoLocal', 'equipoVisitante', 'jornada')->get();
        $pdf = Pdf::loadView('partidos.exportpdf', compact('partidos', 'torneo'));
        return $pdf->download("partidos_torneo_{$torneo->id}.pdf");
    }

    public function exportCedula(Torneo $torneo, Partido $partido)
    {
        $partido->load('equipoLocal.jugadores', 'equipoVisitante.jugadores', 'jornada', 'grupo');
        $pdf = Pdf::loadView('partidos.cedula', compact('partido', 'torneo'));
        return $pdf->download("cedula_partido_{$partido->id}.pdf");
    }

    public function editarResultado(Torneo $torneo, Partido $partido)
    {
        // Verificar que el partido esté finalizado
        if ($partido->status !== 'Finalizado') {
            return redirect()->route('torneos.partidos.show', [$torneo, $partido])
                            ->with('error', 'Solo se pueden editar resultados de partidos finalizados.');
        }

        return view('partidos.editar-resultado', compact('partido', 'torneo'));
    }

    public function actualizarResultado(Request $request, Torneo $torneo, Partido $partido)
    {
        // Verificar que el partido esté finalizado
        if ($partido->status !== 'Finalizado') {
            return redirect()->route('torneos.partidos.show', [$torneo, $partido])
                            ->with('error', 'Solo se pueden editar resultados de partidos finalizados.');
        }

        $deporte = $torneo->deporte_torneo;
        $rules = [
            'observaciones' => 'nullable|string'
        ];

        switch ($deporte) {
            case 'Fútbol':
                $rules['goles_local'] = 'required|integer|min:0';
                $rules['goles_visitante'] = 'required|integer|min:0';
                $rules['ganador_penales'] = 'nullable|boolean';
                break;
                
            case 'Básquetbol':
                $rules['puntos_local'] = 'required|integer|min:0';
                $rules['puntos_visitante'] = 'required|integer|min:0';
                break;
                
            case 'Voleibol':
                $rules['sets_local'] = 'required|integer|min:0|max:5';
                $rules['sets_visitante'] = 'required|integer|min:0|max:5';
                $rules['puntos_local'] = 'required|integer|min:0';
                $rules['puntos_visitante'] = 'required|integer|min:0';
                break;
        }

        $data = $request->validate($rules);

        $partido->update($data);

        return redirect()->route('torneos.partidos.show', [$torneo, $partido])
                        ->with('success', 'Resultado actualizado correctamente.');
    }





    // MÉTODO: Mostrar vista para registrar goles CON VALIDACIONES
    public function registrarGoles(Torneo $torneo, Partido $partido)
    {
        // Validar que el partido tenga resultado registrado
        if ($partido->status !== 'Finalizado' || ($partido->goles_local === null && $partido->goles_visitante === null)) {
            return redirect()->route('torneos.partidos.registrar-resultado', [$torneo, $partido])
                            ->with('error', 'Debes registrar el resultado del partido primero.');
        }

        $partido->load([
            'equipoLocal.jugadores', 
            'equipoVisitante.jugadores',
            'goles.jugador',
            'jornada'
        ]);
        
        // Calcular goles actuales registrados
        $golesActualesLocal = $partido->goles()->where('equipo_id', $partido->equipo_local_id)->count();
        $golesActualesVisitante = $partido->goles()->where('equipo_id', $partido->equipo_visitante_id)->count();
        
        return view('partidos.registrar-goles', compact(
            'partido', 
            'torneo', 
            'golesActualesLocal', 
            'golesActualesVisitante'
        ));
    }

    // MÉTODO: Guardar gol individual CON VALIDACIONES
    public function guardarGol(Request $request, Torneo $torneo, Partido $partido)
    {
        $data = $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'jugador_id' => 'required|exists:jugadores,id',
            'minuto_gol' => 'required|integer|min:1|max:120',
            'tipo_gol' => 'required|in:Normal,Penal,Autogol,Tiro Libre'
        ]);

        // VALIDACIÓN: El jugador debe pertenecer a uno de los equipos del partido
        $jugador = \App\Models\Jugador::find($data['jugador_id']);
        if ($jugador->equipo_id !== $partido->equipo_local_id && $jugador->equipo_id !== $partido->equipo_visitante_id) {
            return redirect()->back()->with('error', 'El jugador no pertenece a ninguno de los equipos de este partido.');
        }

        // LÓGICA ESPECIAL PARA AUTOGOLES
        if ($data['tipo_gol'] === 'Autogol') {
            // El gol se registra para el jugador que lo anotó, pero suma al equipo contrario
            if ($jugador->equipo_id === $partido->equipo_local_id) {
                // Jugador del equipo local anota autogol = suma al visitante
                $data['equipo_id'] = $partido->equipo_visitante_id;
            } else {
                // Jugador del equipo visitante anota autogol = suma al local
                $data['equipo_id'] = $partido->equipo_local_id;
            }
        } else {
            // Para goles normales, el equipo es el del jugador
            $data['equipo_id'] = $jugador->equipo_id;
        }

        $data['partido_id'] = $partido->id;

        // Crear el gol
        \App\Models\Gol::create($data);

        // Calcular goles actuales después de agregar
        $golesActualesLocal = $partido->goles()->where('equipo_id', $partido->equipo_local_id)->count();
        $golesActualesVisitante = $partido->goles()->where('equipo_id', $partido->equipo_visitante_id)->count();

        // VALIDACIÓN: No puede exceder el resultado original
        if ($golesActualesLocal > $partido->goles_local || $golesActualesVisitante > $partido->goles_visitante) {
            // Eliminar el gol recién creado
            \App\Models\Gol::where('partido_id', $partido->id)
                        ->where('jugador_id', $data['jugador_id'])
                        ->where('minuto_gol', $data['minuto_gol'])
                        ->latest()
                        ->first()
                        ->delete();
            
            return redirect()->back()->with('error', 
                "No puedes registrar más goles. Resultado original: {$partido->goles_local} - {$partido->goles_visitante}. " .
                "Goles registrados: {$golesActualesLocal} - {$golesActualesVisitante}"
            );
        }

        return redirect()->back()->with('success', 'Gol registrado correctamente.');
    }

    // MÉTODO: Registrar puntos CON VALIDACIONES
    public function registrarPuntos(Torneo $torneo, Partido $partido)
    {
        // Validar que el partido tenga resultado registrado
        if ($partido->status !== 'Finalizado' || ($partido->puntos_local === null && $partido->puntos_visitante === null)) {
            return redirect()->route('torneos.partidos.registrar-resultado', [$torneo, $partido])
                            ->with('error', 'Debes registrar el resultado del partido primero.');
        }

        $partido->load([
            'equipoLocal.jugadores', 
            'equipoVisitante.jugadores',
            'puntosAnotados.jugador',
            'jornada'
        ]);
        
        // Calcular puntos actuales registrados
        $puntosActualesLocal = $partido->puntosAnotados()->where('equipo_id', $partido->equipo_local_id)->sum('puntos');
        $puntosActualesVisitante = $partido->puntosAnotados()->where('equipo_id', $partido->equipo_visitante_id)->sum('puntos');
        
        return view('partidos.registrar-puntos', compact(
            'partido', 
            'torneo', 
            'puntosActualesLocal', 
            'puntosActualesVisitante'
        ));
    }

    // MÉTODO: Guardar punto individual CON VALIDACIONES
    public function guardarPunto(Request $request, Torneo $torneo, Partido $partido)
    {
        $data = $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'jugador_id' => 'required|exists:jugadores,id',
            'puntos' => 'required|integer|min:1',
            'set_numero' => 'nullable|integer|min:1|max:5',
            'cuarto_numero' => 'nullable|integer|min:1|max:4'
        ]);

        // VALIDACIÓN: El jugador debe pertenecer a uno de los equipos del partido
        $jugador = \App\Models\Jugador::find($data['jugador_id']);
        if ($jugador->equipo_id !== $partido->equipo_local_id && $jugador->equipo_id !== $partido->equipo_visitante_id) {
            return redirect()->back()->with('error', 'El jugador no pertenece a ninguno de los equipos de este partido.');
        }

        // ASIGNAR el equipo correcto basado en el jugador (no en el formulario)
        $data['equipo_id'] = $jugador->equipo_id;
        $data['partido_id'] = $partido->id;

        // Crear el registro temporal para validar
        $puntoTemp = \App\Models\PuntoAnotado::create($data);

        // Calcular puntos actuales después de agregar
        $puntosActualesLocal = $partido->puntosAnotados()->where('equipo_id', $partido->equipo_local_id)->sum('puntos');
        $puntosActualesVisitante = $partido->puntosAnotados()->where('equipo_id', $partido->equipo_visitante_id)->sum('puntos');

        // VALIDACIÓN: No puede exceder el resultado original
        if ($puntosActualesLocal > $partido->puntos_local || $puntosActualesVisitante > $partido->puntos_visitante) {
            // Eliminar el punto recién creado
            $puntoTemp->delete();
            
            return redirect()->back()->with('error', 
                "No puedes registrar más puntos. Resultado original: {$partido->puntos_local} - {$partido->puntos_visitante}. " .
                "Puntos registrados: " . ($puntosActualesLocal - $data['puntos']) . " - " . ($puntosActualesVisitante - $data['puntos'])
            );
        }

        return redirect()->back()->with('success', 'Puntos registrados correctamente.');
    }





    // MÉTODO: Mostrar vista para registrar asistencias (pases)
    public function registrarAsistencias(Torneo $torneo, Partido $partido)
    {
        // Validar que el partido tenga resultado registrado
        if ($partido->status !== 'Finalizado') {
            return redirect()->route('torneos.partidos.registrar-resultado', [$torneo, $partido])
                            ->with('error', 'Debes registrar el resultado del partido primero.');
        }

        $partido->load([
            'equipoLocal.jugadores', 
            'equipoVisitante.jugadores',
            'asistencias.jugador',
            'asistencias.gol',
            'asistencias.puntoAnotado',
            'goles.jugador',
            'puntosAnotados.jugador',
            'jornada'
        ]);
        
        return view('partidos.registrar-asistencias', compact('partido', 'torneo'));
    }




    // MÉTODO: Guardar asistencia (pase)
    public function guardarAsistencia(Request $request, Torneo $torneo, Partido $partido)
    {
        $data = $request->validate([
            'jugador_id' => 'required|exists:jugadores,id',
            'tipo_asistencia' => 'required|string',
            'gol_id' => 'nullable|exists:goles,id',
            'punto_id' => 'nullable|exists:puntos_anotados,id'
        ]);

        // VALIDACIÓN: El jugador debe pertenecer a uno de los equipos del partido
        $jugador = \App\Models\Jugador::find($data['jugador_id']);
        if ($jugador->equipo_id !== $partido->equipo_local_id && $jugador->equipo_id !== $partido->equipo_visitante_id) {
            return redirect()->back()->with('error', 'El jugador no pertenece a ninguno de los equipos de este partido.');
        }

        // VALIDACIÓN: Si es fútbol, debe tener gol_id. Si es básquet/voley, debe tener punto_id
        if ($torneo->deporte_torneo === 'Fútbol') {
            if (empty($data['gol_id'])) {
                return redirect()->back()->with('error', 'Debes seleccionar un gol para relacionar la asistencia.');
            }
            
            // NUEVA VALIDACIÓN: Verificar que asistencia y gol sean del mismo equipo
            $gol = \App\Models\Gol::find($data['gol_id']);
            if ($jugador->equipo_id !== $gol->equipo_id) {
                return redirect()->back()->with('error', 'La asistencia debe ser del mismo equipo que anotó el gol.');
            }
            
            $data['punto_id'] = null;
            
            // Validar que el gol no tenga ya una asistencia
            $existeAsistencia = \App\Models\Asistencia::where('gol_id', $data['gol_id'])->first();
            if ($existeAsistencia) {
                return redirect()->back()->with('error', 'Este gol ya tiene una asistencia registrada.');
            }
        } else {
            if (empty($data['punto_id'])) {
                return redirect()->back()->with('error', 'Debes seleccionar una anotación de puntos para relacionar la asistencia.');
            }
            
            // NUEVA VALIDACIÓN: Verificar que asistencia y punto sean del mismo equipo
            $punto = \App\Models\PuntoAnotado::find($data['punto_id']);
            if ($jugador->equipo_id !== $punto->equipo_id) {
                return redirect()->back()->with('error', 'La asistencia debe ser del mismo equipo que anotó los puntos.');
            }
            
            $data['gol_id'] = null;
            
            // Validar que el punto no tenga ya una asistencia
            $existeAsistencia = \App\Models\Asistencia::where('punto_id', $data['punto_id'])->first();
            if ($existeAsistencia) {
                return redirect()->back()->with('error', 'Esta anotación de puntos ya tiene una asistencia registrada.');
            }
        }

        $data['partido_id'] = $partido->id;

        \App\Models\Asistencia::create($data);

        return redirect()->back()->with('success', 'Asistencia registrada correctamente.');
    }





    // MÉTODO: Eliminar asistencia
    public function eliminarAsistencia(Torneo $torneo, Partido $partido, \App\Models\Asistencia $asistencia)
    {
        // VALIDACIÓN: Solo se pueden eliminar asistencias del partido actual
        if ($asistencia->partido_id !== $partido->id) {
            return redirect()->back()->with('error', 'No puedes eliminar asistencias de otros partidos.');
        }

        $asistencia->delete();

        return redirect()->back()->with('success', 'Asistencia eliminada correctamente.');
    }








    // MÉTODO: Guardar incidente CON VALIDACIONES
public function guardarIncidente(Request $request, Torneo $torneo, Partido $partido)
{
    $data = $request->validate([
        'jugador_id' => 'required|exists:jugadores,id',
        'tipo_incidente' => 'required|in:tarjeta_amarilla,tarjeta_roja,lesion,incidente_disciplinario',
        'minuto_incidente' => 'required|integer|min:1|max:120',
        'nombre_incidente' => 'nullable|string',
        'nombre_lesion' => 'nullable|string'
    ]);

    // VALIDACIÓN: El jugador debe pertenecer a uno de los equipos del partido
    $jugador = \App\Models\Jugador::find($data['jugador_id']);
    if ($jugador->equipo_id !== $partido->equipo_local_id && $jugador->equipo_id !== $partido->equipo_visitante_id) {
        return redirect()->back()->with('error', 'El jugador no pertenece a ninguno de los equipos de este partido.');
    }

    // VALIDACIÓN: El jugador no puede tener más de 2 tarjetas amarillas
    $tarjetasAmarillas = \App\Models\Incidente::where('partido_id', $partido->id)
                                            ->where('jugador_id', $data['jugador_id'])
                                            ->where('tipo_incidente', 'tarjeta_amarilla')
                                            ->count();

    if ($data['tipo_incidente'] === 'tarjeta_amarilla' && $tarjetasAmarillas >= 2) {
        return redirect()->back()->with('error', 
            'Un jugador no puede tener más de 2 tarjetas amarillas en el mismo partido.'
        );
    }

    // VALIDACIÓN: El jugador no puede recibir tarjeta si ya tiene roja
    $tieneRoja = \App\Models\Incidente::where('partido_id', $partido->id)
                                    ->where('jugador_id', $data['jugador_id'])
                                    ->where('tipo_incidente', 'tarjeta_roja')
                                    ->exists();

    if ($tieneRoja && in_array($data['tipo_incidente'], ['tarjeta_amarilla', 'tarjeta_roja'])) {
        return redirect()->back()->with('error', 
            'Un jugador con tarjeta roja no puede recibir más tarjetas.'
        );
    }

    $data['partido_id'] = $partido->id;

    // Establecer valores por defecto para campos no utilizados
    if (!isset($data['nombre_incidente'])) {
        $data['nombre_incidente'] = 'N/A';
    }
    if (!isset($data['nombre_lesion'])) {
        $data['nombre_lesion'] = 'N/A';
    }

    \App\Models\Incidente::create($data);

    return redirect()->back()->with('success', 'Incidente registrado correctamente.');
}





    



    
    // MÉTODO: Eliminar gol CON VALIDACIONES
    public function eliminarGol(Torneo $torneo, Partido $partido, \App\Models\Gol $gol)
    {
        // VALIDACIÓN: Solo se pueden eliminar goles del partido actual
        if ($gol->partido_id !== $partido->id) {
            return redirect()->back()->with('error', 'No puedes eliminar goles de otros partidos.');
        }

        $gol->delete();

        return redirect()->back()->with('success', 'Gol eliminado correctamente.');
    }

    // MÉTODO: Eliminar punto CON VALIDACIONES
    public function eliminarPunto(Torneo $torneo, Partido $partido, \App\Models\PuntoAnotado $punto)
    {
        // VALIDACIÓN: Solo se pueden eliminar puntos del partido actual
        if ($punto->partido_id !== $partido->id) {
            return redirect()->back()->with('error', 'No puedes eliminar puntos de otros partidos.');
        }

        $punto->delete();

        return redirect()->back()->with('success', 'Punto eliminado correctamente.');
    }

    // MÉTODO: Eliminar incidente CON VALIDACIONES
    public function eliminarIncidente(Torneo $torneo, Partido $partido, \App\Models\Incidente $incidente)
    {
        // VALIDACIÓN: Solo se pueden eliminar incidentes del partido actual
        if ($incidente->partido_id !== $partido->id) {
            return redirect()->back()->with('error', 'No puedes eliminar incidentes de otros partidos.');
        }

        $incidente->delete();

        return redirect()->back()->with('success', 'Incidente eliminado correctamente.');
    }


        public function registrarIncidentes(Torneo $torneo, Partido $partido)
        {
            // Validar que el partido tenga resultado registrado
            if ($partido->status !== 'Finalizado') {
                return redirect()->route('torneos.partidos.registrar-resultado', [$torneo, $partido])
                                ->with('error', 'Debes registrar el resultado del partido primero.');
            }

            $partido->load([
                'equipoLocal.jugadores', 
                'equipoVisitante.jugadores',
                'incidentes.jugador',
                'jornada'
            ]);
            
            return view('partidos.registrar-incidentes', compact('partido', 'torneo'));
        }
    
}