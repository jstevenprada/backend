<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\PacienteTratamiento;
use App\Services\CitaValidation;
use Carbon\Carbon;

class CitaController extends Controller
{
    protected $citaValidation;

    public function __construct(CitaValidation $citaValidation)
    {
        $this->citaValidation = $citaValidation;
    }

    public function getCitas()
    {
        $data = Cita::with('paciente')
        ->orderBy('fecha', 'desc')
        ->orderBy('hora', 'desc')
        ->get();
        return response()->json([
            'success' => true,
            'message' => 'Citas cargadas exitosamente.',
            'citas' => $data,
        ], 200);
    }

    public function getTotalCitas(Request $request)
    {
        date_default_timezone_set('America/Bogota');
        $hoy = date('Y-m-d');
        $citasCount = Cita::where('fecha', $hoy)->count();
        return response()->json([
            'success' => true,
            'message' => 'Citas del día de hoy cargadas correctamente.',
            'citasCount' => $citasCount,
        ], 200);
    }

    public function getCalendar()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfNextMonth = Carbon::now()->addMonth()->endOfMonth();

        $citas = Cita::with('paciente')
            ->whereBetween('fecha', [$startOfMonth, $endOfNextMonth])
            ->get();

        $data = $citas->map(function ($cita) {
            $start = Carbon::createFromFormat('Y-m-d H:i:s', $cita->fecha . ' ' .$cita->hora);
            $end = $start->copy()->addMinutes(intval($cita->duracion));

            return [
                'start' => $start->format('Y-m-d H:i'),
                'end' => $end->format('Y-m-d H:i'),
                'title' => $cita->paciente->nombre_full.' '.$cita->paciente->tipo." ".$cita->paciente->tratamientoActivo->tipo
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Citas cargadas exitosamente.',
            'citas' => $data,
        ], 200);
    }

    public function setAsistencia(Request $request)
    {
        try {
            $id = $request->id;
            $idPaciente = $request->id_paciente;

            // Reglas:
            // 1. No tener marcada la clasificación de paciente particular parcial
            // 2. No tener habilitado la categoría 4x2
            // 3. Control reagendamiento debe validar asistencia para sumar
            // 4. Sólo pacientes nuevos creados de cero nuevo = 1
            // 5. No cuenta en retención
            $paciente = Paciente::find($idPaciente);
            if ($paciente->nuevo === 1 && $paciente->tipo === 'Ecopetrol' && $paciente->tratamientoActivo->tipo === 'Ortodoncia' && $paciente->tratamientoActivo->CUATROXDOS === 0) {
                $citasCount = Cita::where('id_paciente', $idPaciente)->count();
                $controlesCount = Cita::where('id_paciente', $idPaciente)
                                    ->where('tipo', 'Control')
                                    ->count();
                date_default_timezone_set('America/Bogota');
                $fechaActual = date('Y-m-d');

                if ($citasCount === 2) {
                    $tratamiento->fase1 = $fechaActual;
                }

                if ($controlesCount === 6 || $controlesCount === 12) {
                    $tratamiento = $paciente->tratamientoActivo;
                    
                    switch ($tratamiento->fase_activa) {
                        case 'Fase 1':
                            $tratamiento->fase2 = $fechaActual;
                            break;
                        case 'Fase 2':
                            $tratamiento->fase3 = $fechaActual;
                            break;
                        // case 'Fase 3':
                        //     $tratamiento->auditoria = $fechaActual;
                        //     break;
                    }
                }

                
                $tratamiento->save();
            }

            $cita = Cita::find($id);
            $cita->asistencia = 1;
            $cita->save();

            return response()->json([
                'success' => true,
                'message' => 'Asistencia confirmada correctamente.',
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function detailCita(Request $request)
    {
        $id = $request->id;
        $data = Cita::where('id', $id)->get();
        return response()->json([
            'success' => true,
            'message' => 'Detalle de cita cargada correctamente.',
            'cita' => $data,
        ], 200);
    }

    public function saveCita(Request $request)
    {
        $validator = $this->citaValidation->validateSave($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $idPaciente = $request->id_paciente;
            $cita = Cita::create([
                'id_paciente' => $idPaciente,
                'tipo' => $request->tipo,
                'tipo2' => $request->tipo2,
                'fecha' => $request->fecha,
                'hora' => $request->hora,
                'duracion' => $request->duracion,
                'procedimiento' => $request->procedimiento,
                'notas' => $request->notas,
                'observacion' => $request->observacion,
                'acompañante' => $request->acompañante
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cita agendada correctamente.',
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateCita(Request $request)
    {
        $validator = $this->citaValidation->validateUpdate($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $idPaciente = $request->id_paciente;
            $idCita = $request->id;

            $cita = Cita::find($idCita);
            $cita->id_paciente = $idPaciente;
            $cita->tipo = $request->tipo;
            $cita->tipo2 = $request->tipo2;
            $cita->fecha = $request->fecha;
            $cita->hora = $request->hora;
            $cita->duracion = $request->duracion;
            $cita->procedimiento = $request->procedimiento;
            $cita->notas = $request->notas;
            $cita->observacion = $request->observacion;
            $cita->acompañante = $request->acompañante;
            $cita->save();

            return response()->json([
                'success' => true,
                'message' => 'Cita actualizada correctamente.',
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
