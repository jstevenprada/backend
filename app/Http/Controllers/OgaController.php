<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Oga;

class OgaController extends Controller
{
    public function getOgas()
    {
        $data = Oga::all();
        return response()->json([
            'success' => true,
            'message' => 'Ogas cargados exitosamente.',
            'ogas' => $data,
        ], 200);
    }
}
