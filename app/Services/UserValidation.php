<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;
use App\Rules\StrongPassword;

class UserValidation
{
    /**
     * Valida los datos del registro de usuario.
     *
     * @param array $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validateRegisterData(array $data)
    {
        $validator = Validator::make($data, [
            'user' => 'required|min:3|max:50',
            // 'password' => ['required', new StrongPassword],
            'name' => 'required|min:10|max:100',
            'perfil_id' => 'required|exists:perfil,id',
            'email' => 'required|min:12|max:100|email:rfc'
        ]);

        return $validator;
    }

    public function validateLoginData(array $data)
    {
        $validator = Validator::make($data, [
            'user' => 'required|min:3|max:50',
            'password' => ['required', new StrongPassword]
        ]);

        return $validator;
    }
}