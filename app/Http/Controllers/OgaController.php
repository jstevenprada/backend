<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Oga;
use App\Services\OgaValidation;

class OgaController extends Controller
{
    protected $ogaValidation;

    public function __construct(OgaValidation $ogaValidation)
    {
        $this->ogaValidation = $ogaValidation;
    }

    public function getOgas()
    {
        $data = Oga::all();
        return response()->json([
            'success' => true,
            'message' => 'Ogas cargados exitosamente.',
            'ogas' => $data,
        ], 200);
    }

    public function saveOga(Request $request)
    {
        $validator = $this->ogaValidation->validateSave($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $oga = Oga::create([
                'nombre' => $request->nombre,
                'direccion' => $request->direccion,
                'ciudad' => $request->ciudad,
                'telefono' => $request->telefono,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Oga creado exitosamente.',
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateOga(Request $request)
    {
        $validator = $this->ogaValidation->validateUpdate($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $id = $request->id;
            $oga = Oga::find($id);
            $oga->nombre = $request->nombre;
            $oga->direccion = $request->direccion;
            $oga->ciudad = $request->ciudad;
            $oga->telefono = $request->telefono;
            $oga->save();

            return response()->json([
                'success' => true,
                'message' => 'Oga actualizado correctamente.',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
