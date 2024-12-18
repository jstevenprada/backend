<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DiaNoLaboral;
use App\Services\DiaNoLaboralValidation;

class DiaNoLaboralController extends Controller
{
    protected $dianolaboralValidation;

    public function __construct(DiaNoLaboralValidation $dianolaboralValidation)
    {
        $this->dianolaboralValidation = $dianolaboralValidation;
    }

    public function getDiasNoLaborales()
    {
        $data = DiaNoLaboral::all();
        return response()->json([
            'success' => true,
            'message' => 'Días no laborales cargados exitosamente.',
            'dias' => $data,
        ], 200);
    }

    public function saveDiaNoLaboral(Request $request)
    {
        $validator = $this->dianolaboralValidation->validateSave($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $dianolaboral = DiaNoLaboral::create([
                'fecha' => $request->fecha
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Día no laboral creado exitosamente.',
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateDiaNoLaboral(Request $request)
    {
        $validator = $this->dianolaboralValidation->validateUpdate($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $id = $request->id;
            $dia_no_laboral = DiaNoLaboral::find($id);
            $dia_no_laboral->fecha = $request->fecha;
            $dia_no_laboral->save();

            return response()->json([
                'success' => true,
                'message' => 'Día no laboral actualizado correctamente.',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteDiaNoLaboral(Request $request)
    {
        $validator = $this->dianolaboralValidation->validateId($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $id = $request->id;
            $dia_no_laboral = DiaNoLaboral::find($id);
            $dia_no_laboral->delete();

            return response()->json([
                'success' => true,
                'message' => 'Día no laboral eliminado correctamente.',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Plantilla
    // public function deleteDiaNoLaboral()
    // {
    //     $validator = $this->dianolaboralValidation->validateId($request->all());

    //     if ($validator->fails()) {
    //         return response()->json(['success' => false, 'message' => $validator->errors()], 422);
    //     }

    //     try {
            

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Día no laboral eliminado correctamente.',
    //         ], 200);
    //     } catch (Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }
}
