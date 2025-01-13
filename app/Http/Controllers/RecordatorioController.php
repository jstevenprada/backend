<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recordatorio;
use App\Services\RecordatorioValidation;

class RecordatorioController extends Controller
{
    protected $recordatorioValidation;

    public function __construct(RecordatorioValidation $recordatorioValidation)
    {
        $this->recordatorioValidation = $recordatorioValidation;
    }

    public function getTotalRecordatorios(Request $request)
    {
        date_default_timezone_set('America/Bogota');
        $hoy = date('Y-m-d');
        $recordatoriosCount = Recordatorio::where('fecha', $hoy)->count();
        return response()->json([
            'success' => true,
            'message' => 'Recordatorios del día de hoy cargados correctamente.',
            'recordatoriosCount' => $recordatoriosCount,
        ], 200);
    }

    public function getRecordatorios()
    {
        $data = Recordatorio::all();
        return response()->json([
            'success' => true,
            'message' => 'Recordatorios cargados exitosamente.',
            'recordatorios' => $data,
        ], 200);
    }

    public function saveRecordatorio(Request $request)
    {
        $validator = $this->recordatorioValidation->validateSave($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $dianolaboral = Recordatorio::create([
                'descripcion' => $request->descripcion,
                'fecha' => $request->fecha
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Recordatorio creado exitosamente.',
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateRecordatorio(Request $request)
    {
        $validator = $this->recordatorioValidation->validateUpdate($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $id = $request->id;
            $recordatorio = Recordatorio::find($id);
            $recordatorio->descripcion = $request->descripcion;
            $recordatorio->fecha = $request->fecha;
            $recordatorio->save();

            return response()->json([
                'success' => true,
                'message' => 'Recordatorio actualizado correctamente.',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteRecordatorio(Request $request)
    {
        $validator = $this->recordatorioValidation->validateId($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $id = $request->id;
            $recordatorio = Recordatorio::find($id);
            $recordatorio->delete();

            return response()->json([
                'success' => true,
                'message' => 'Recordatorio eliminado correctamente.',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
