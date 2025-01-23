<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;

class AbonoValidation
{

    public function validateSave(array $data)
    {
        $validator = Validator::make($data, [
            'id_paciente' => 'required|exists:paciente,id',
            'valor' => 'required|decimal:0,0',
            'fecha' => 'required|date'
        ]);

        return $validator;
    }

    public function validateUpdate(array $data)
    {
        $validator = Validator::make($data, [
            'id' => 'required|exists:abono,id',
            'id_paciente' => 'required|exists:paciente,id',
            'valor' => 'required|decimal:0,0',
            'fecha' => 'required|date'
        ]);

        return $validator;
    }
}