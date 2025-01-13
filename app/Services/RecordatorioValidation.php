<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;

class RecordatorioValidation
{
    public function validateSave(array $data)
    {
        $validator = Validator::make($data, [
            'descripcion' => 'required|string',
            'fecha' => 'required|date'
        ]);

        return $validator;
    }

    public function validateUpdate(array $data)
    {
        $validator = Validator::make($data, [
            'id' => 'required|exists:recordatorio,id',
            'descripcion' => 'required|string',
            'fecha' => 'required|date',
        ]);

        return $validator;
    }


    public function validateId(array $data)
    {
        $validator = Validator::make($data, [
            'id' => 'required|exists:recordatorio,id'
        ]);

        return $validator;
    }
}