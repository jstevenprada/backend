<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrongPassword implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[!@#$%&*-_.])[A-Za-z\d@$!%*?&]{10,20}$/', $value)) {
            // Si la validación falla, se ejecuta el callback $fail
            $fail('El :attribute debe tener entre 10 y 20 caracteres, e incluir al menos una letra mayúscula, una letra minúscula, un número y un carácter especial.');
        }
    }
}
