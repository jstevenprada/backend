<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\PacienteTratamiento;
use DB;
use Carbon\Carbon;
use App\Services\PacienteValidation;

class PacienteController extends Controller
{
    protected $pacienteValidation;

    public function __construct(PacienteValidation $pacienteValidation)
    {
        $this->pacienteValidation = $pacienteValidation;
    }

    public function getPacientes()
    {
        // $data = Paciente::all()
        // ->map(function ($paciente) {
        //     return [
        //         'id' => $paciente->id,
        //         'oga' => $paciente->oga,
        //         'nombre' => $paciente->nombre_formateado,
        //         'documento_full' => $paciente->tipo_documento." ".$paciente->documento,
        //         'modelo' => $paciente->modelo,
        //         'tipo' => $paciente->tipo." ".$paciente->tratamientoActivo->tipo ?? null,
        //         'lista' => $paciente->nombre_formateado." - ".$paciente->tipo_documento." ".$paciente->documento
        //     ];
        // });

        $data = Paciente::with([
            'tratamientos' => function ($query) {
                $query->orderBy('activo', 'desc');
            },
            'tratamientos.oga'
        ])->get()
        ->map(function ($paciente) {
            $tratamientoActivo = $paciente->tratamientos->first();
            
            return [
                'id' => $paciente->id,
                'oga' => $paciente->tratamientoActivo->oga->nombre_completo ?? null,
                'tipo_documento' => $paciente->tipo_documento,
                'documento' => $paciente->documento,
                'nombre' => $paciente->nombre_formateado,
                'documento_full' => $paciente->tipo_documento . " " . $paciente->documento,
                'modelo' => $paciente->modelo,
                'tipo' => $paciente->tipo." ".$paciente->tratamientoActivo->tipo ?? null,
                'lista' => $paciente->nombre_formateado . " - " . $paciente->tipo_documento . " " . $paciente->documento,
                'inicio_tratamiento' => $paciente->tratamientoActivo->montaje,
                'etapa_tratamiento' => $paciente->tratamientoActivo->fase_activa,
                'meses_tratamiento' => $paciente->tratamientoActivo->montaje
                                        ? Carbon::parse($paciente->tratamientoActivo->montaje)->diffInMonths(now())
                                        : null,
            ];
        });
        return response()->json([
            'success' => true,
            'message' => 'Pacientes cargados exitosamente.',
            'pacientes' => $data,
        ], 200);
    }

    public function detail(Request $request)
    {
        $validator = $this->pacienteValidation->validateDetail($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        $idPaciente = $request->id;
        $paciente = Paciente::with([
            'tratamientos' => function ($query) {
                $query->orderBy('activo', 'desc');
            },
            'tratamientos.oga'
        ])->find($idPaciente);
        return response()->json([
            'success' => true,
            'message' => 'Datos del paciente cargados exitosamente.',
            'paciente' => $paciente,
        ], 200);
    }

    public function savePaciente(Request $request)
    {
        $validator = $this->pacienteValidation->validateSave($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        $modelo = 3851;
        $bd_modelo = Paciente::max('modelo');
        if ($bd_modelo >= $modelo) $modelo = $bd_modelo+1;

        try {
            $paciente = Paciente::create([
                'tipo_documento' => $request->tipodcto,
                'documento' => $request->documento,
                'nombre' => $request->nombre,
                'fecha_nacimiento' => $request->fechas['fechatxt'],
                'tipo' => $request->cliente,
                'modelo' => $modelo,
                'genero' => $request->genero,
                'CIE10' => $request->cie10,
                'telefono' => $request->telefono
            ]);

            $paciente_id = $paciente->id;

            // $fase1 = $request->fechas['fase1txt'];
            // if ($request->cliente === 'Ecopetrol' && $request->tratamiento === 'Ortodoncia') $fase1 = date('Y-m-d');

            $tratamiento = PacienteTratamiento::create([
                'paciente_id' => $paciente_id,
                'tipo' => $request->tratamiento,
                'paquete' => $request->paquete,
                'examen' => $request->fechas['examentxt'],
                'montaje' => $request->fechas['montajetxt'],
                'aparato_nuevo' => $request->fechas['apnuevotxt'],
                'oga_id' => $request->oga,
                'fase1' => $request->fechas['fase1txt'],
                'fase2' => $request->fechas['fase2txt'],
                'fase3' => $request->fechas['fase3txt'],
                'auditoria' => $request->fechas['auditoriatxt'],
                'fase4' => $request->fechas['fase4txt'],
                'CUATROXDOS' => $request->cuatroxdos,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Paciente creado exitosamente.',
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updatePaciente(Request $request)
    {
        $validator = $this->pacienteValidation->validateDetail($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $id = $request->id;
            $paciente = Paciente::find($id);
            $paciente->tipo_documento = $request->tipodcto;
            $paciente->documento = $request->documento;
            $paciente->nombre = $request->nombre;
            $paciente->fecha_nacimiento = $request->fechas['fechatxt'];
            $paciente->tipo = $request->cliente;
            $paciente->genero = $request->genero;
            $paciente->CIE10 = $request->cie10;
            $paciente->telefono = $request->telefono;

            if ($paciente->isDirty()) {
                $paciente->save();
            }

            $tratamiento_id = $request->tratamiento_id;
            $tratamiento = PacienteTratamiento::find($tratamiento_id);
            $tratamiento->tipo = $request->tratamiento;
            $tratamiento->paquete = $request->paquete;
            $tratamiento->examen = $request->fechas['examentxt'];
            $tratamiento->montaje = $request->fechas['montajetxt'];
            $tratamiento->aparato_nuevo = $request->fechas['apnuevotxt'];
            $tratamiento->oga_id = $request->oga;
            $tratamiento->fase1 = $request->fechas['fase1txt'];
            $tratamiento->fase2 = $request->fechas['fase2txt'];
            $tratamiento->fase3 = $request->fechas['fase3txt'];
            $tratamiento->auditoria = $request->fechas['auditoriatxt'];
            $tratamiento->fase4 = $request->fechas['fase4txt'];
            $tratamiento->CUATROXDOS = $request->cuatroxdos;

            if ($tratamiento->isDirty()) {
                $tratamiento->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Paciente actualizado correctamente.',
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // public function setTipificacion(Request $request)
    // {
    //     $validator = $this->pacienteValidation->validateDetail($request->id);

    //     if ($validator->fails()) {
    //         return response()->json(['success' => false, 'message' => $validator->errors()], 422);
    //     }

    //     $id = $request->id;

    //     try {
    //         $tratamiento = PacienteTratamiento::where('paciente_id', $id)->first();

    //         if ($tratamiento) {
    //             $tratamiento->activo = 0;
    //             $tratamiento->save();

    //             // Crear lógica ortopedia
    //             $tratamiento = PacienteTratamiento::create([
    //                 'paciente_id' => $id,
    //                 'tipo' => $request->tratamiento,
    //                 'paquete' => $request->paquete,
    //                 'examen' => $request->fechas['examentxt'],
    //                 'montaje' => $request->fechas['montajetxt'],
    //                 'aparato_nuevo' => $request->fechas['apnuevotxt']
    //             ]);

    //             return response()->json([
    //                 'success' => true,
    //                 'message' => 'Tratamiento actualizado a ortopedia correctamente.',
    //             ], 200);
    //         } else {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'El paciente no tiene un tratamiento activo.'
    //             ], 500);
    //         }
    //     } catch (Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function setOrtopedia(Request $request)
    {
        $validator = $this->pacienteValidation->validateDetail($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        $id = $request->id;

        try {
            $tratamiento = PacienteTratamiento::where('paciente_id', $id)->first();

            if ($tratamiento) {
                $tratamiento->activo = 0;
                $tratamiento->save();

                // Crear lógica ortopedia
                $tratamiento = PacienteTratamiento::create([
                    'paciente_id' => $id,
                    'tipo' => $request->tratamiento,
                    'paquete' => $request->paquete,
                    'examen' => $request->fechas['examentxt'],
                    'montaje' => $request->fechas['montajetxt'],
                    'aparato_nuevo' => $request->fechas['apnuevotxt']
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Tratamiento actualizado a ortopedia correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'El paciente no tiene un tratamiento activo.'
                ], 500);
            }
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function setOrtodoncia(Request $request)
    {
        $validator = $this->pacienteValidation->validateDetail($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        $id = $request->id;

        try {
            $tratamiento = PacienteTratamiento::where('paciente_id', $id)->first();

            if ($tratamiento) {
                $tratamiento->activo = 0;
                $tratamiento->save();

                // Crear lógica ortodoncia
                $tratamiento = PacienteTratamiento::create([
                    'paciente_id' => $id,
                    'tipo' => $request->tratamiento,
                    'paquete' => $request->paquete,
                    'examen' => $request->fechas['examentxt'],
                    'montaje' => $request->fechas['montajetxt'],
                    'aparato_nuevo' => $request->fechas['apnuevotxt'],
                    'oga_id' => $request->oga,
                    'fase1' => $request->fechas['fase1txt'],
                    'fase2' => $request->fechas['fase2txt'],
                    'fase3' => $request->fechas['fase3txt'],
                    'auditoria' => $request->fechas['auditoriatxt'],
                    'fase4' => $request->fechas['fase4txt']
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Tratamiento actualizado a ortodoncia correctamente.',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'El paciente no tiene un tratamiento activo.'
                ], 500);
            }
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
