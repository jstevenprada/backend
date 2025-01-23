<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;
use App\Rules\StrongPassword;
use App\Rules\MatchOldPassword;
use App\Rules\StrongNewPassword;

class UserValidation
{
    /**
     * Valida los datos del registro de usuario.
     *
     * @param array $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validateUpdatePassword(array $data)
    {
        $validator = Validator::make($data, [
            'old_password' => ['required', new MatchOldPassword],
            'new_password' => [
                'required',
                'different:old_password',
                new StrongNewPassword
            ],
            'confirm_password' => 'required|same:new_password',
        ]);

        return $validator;
    }

    public function validateRegisterData(array $data)
    {
        $validator = Validator::make($data, [
            'user' => 'required|min:3|max:50|unique:users,user',
            // 'password' => ['required', new StrongPassword],
            'name' => 'required|min:10|max:100',
            'perfil_id' => 'required|exists:perfil,id',
            'email' => 'required|min:12|max:100|email:rfc|unique:users,email'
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

    public function validateUpdate(array $data)
    {
        $validator = Validator::make($data, [
            'id' => 'required|exists:users,id',
            'name' => 'required|min:10|max:100',
            'perfil_id' => 'required|exists:perfil,id',
            'email' => 'required|min:12|max:100|email:rfc|unique:users,email,'.$data['id'],
        ]);

        return $validator;
    }

    public function validateRecovery(array $data)
    {
        $validator = Validator::make($data, [
            'user' => 'required|min:3|max:50|exists:users,user',
            'email' => 'required|min:12|max:100|email:rfc|exists:users,email',
        ]);

        return $validator;
    }
}