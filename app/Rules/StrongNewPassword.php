<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class StrongNewPassword implements Rule
{
    public function passes($attribute, $value)
    {
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%&*_\-+.?])[A-Za-z\d!@#$%&*_\-+.?]{10,20}$/', $value);
    }

    public function message()
    {
        return 'La nueva contraseña debe tener entre 10 y 20 caracteres, incluir al menos una letra mayúscula, una letra minúscula, un número y un carácter especial.';
    }
}