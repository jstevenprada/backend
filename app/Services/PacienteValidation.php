<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;

class PacienteValidation
{
    public function validateDetail(array $data)
    {
        $validator = Validator::make($data, [
            'id' => 'required|exists:paciente,id'
        ]);

        return $validator;
    }

    public function validateSave(array $data)
    {
        $validator = Validator::make($data, [
            'tipodcto' => 'required|in:RC,TI,CC',
            'documento' => 'required|integer',
            'nombre' => 'required|string',
            'fechas.fechatxt' => 'required|date',
            'cliente' => 'required|in:Particular,Ecopetrol,Sin asignar',
            'genero' => 'required|in:F,M',
            'cie10' => 'nullable|string'
        ]);

        return $validator;
    }
}