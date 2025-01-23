<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Abono;
use App\Services\AbonoValidation;

class AbonoController extends Controller
{
    protected $abonoValidation;

    public function __construct(AbonoValidation $abonoValidation)
    {
        $this->abonoValidation = $abonoValidation;
    }

    public function getAbonos()
    {
        $data = Abono::with('paciente')->orderBy('fecha', 'desc')->get();
        return response()->json([
            'success' => true,
            'message' => 'Abonos cargados exitosamente.',
            'abonos' => $data,
        ], 200);
    }

    public function saveAbono(Request $request)
    {
        $validator = $this->abonoValidation->validateSave($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $abono = Abono::create([
                'id_paciente' => $request->id_paciente,
                'valor' => $request->valor,
                'fecha' => $request->fecha,
                'descripcion' => $request->descripcion,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Abono creado correctamente.',
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateAbono(Request $request)
    {
        $validator = $this->abonoValidation->validateUpdate($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $id = $request->id;
            $abono = Abono::find($id);
            $abono->id_paciente = $request->id_paciente;
            $abono->valor = $request->valor;
            $abono->fecha = $request->fecha;
            $abono->descripcion = $request->descripcion;
            $abono->save();

            return response()->json([
                'success' => true,
                'message' => 'Abono actualizado correctamente.',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
