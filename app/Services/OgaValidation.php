<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;

class OgaValidation
{
    public function validateSave(array $data)
    {
        $validator = Validator::make($data, [
            'nombre' => 'required|string'
        ]);

        return $validator;
    }

    public function validateUpdate(array $data)
    {
        $validator = Validator::make($data, [
            'id' => 'required|exists:oga,id',
            'nombre' => 'required|string'
        ]);

        return $validator;
    }


    public function validateId(array $data)
    {
        $validator = Validator::make($data, [
            'id' => 'required|exists:oga,id'
        ]);

        return $validator;
    }
}