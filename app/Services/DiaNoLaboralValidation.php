<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;

class DiaNoLaboralValidation
{
    public function validateSave(array $data)
    {
        $validator = Validator::make($data, [
            'fecha' => 'required|date|unique:dias_no_laborales,fecha'
        ]);

        return $validator;
    }

    public function validateUpdate(array $data)
    {
        $validator = Validator::make($data, [
            'id' => 'required|exists:dias_no_laborales,id',
            'fecha' => 'required|date|unique:dias_no_laborales,fecha,'.$data['id'],
        ]);

        return $validator;
    }

        public function validateId(array $data)
    {
        $validator = Validator::make($data, [
            'id' => 'required|exists:dias_no_laborales,id'
        ]);

        return $validator;
    }
}