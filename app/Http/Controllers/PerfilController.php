<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perfil;

class PerfilController extends Controller
{
    public function getPerfiles()
    {
        $data = Perfil::all();
        return response()->json([
            'success' => true,
            'message' => 'Perfiles cargados exitosamente.',
            'perfiles' => $data
        ], 201);
    }
}
