<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Paciente;

class FormatoController extends Controller
{
    public function generarPDF(Request $request)
    {
        $idPaciente = $request->id_paciente;
        $paciente = Paciente::with([
            'tratamientos' => function ($query) {
                $query->orderBy('activo', 'desc');
            },
            'tratamientos.oga'
        ])->find($idPaciente);
        $formato = $request->formato;

        // return $paciente;

        $data = ['paciente' => $paciente];

        $vistas = [
            'Control de calidad' => 'control_calidad',
            'Contrareferencia' => 'contrareferencia',
        ];

        $vista = $vistas[$formato] ?? null;

        if ($formato === 'Control de calidad') {
            $data = array_merge($data, $request->only(['fase']));
        }
        if ($formato === 'Contrareferencia') {
            $data = array_merge($data, $request->only(['subjetivo', 'hallazgos', 'analisis', 'plan']));
        }

        // Generar el PDF
        $pdf = Pdf::loadView($vista, $data);
        return $pdf->stream('Formato_' . $vista . '.pdf', ['Attachment' => false]);
    }
}
