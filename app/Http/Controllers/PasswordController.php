<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;

class PasswordController extends Controller
{
    public function enviarContraseñaTemporal($email, $password)
    {        
        // Aquí puedes usar Mail para enviar la contraseña
        Mail::raw("Tu contraseña temporal es: $password", function ($message) use ($email) {
            $message->to($email)
            ->subject('Contraseña temporal');
        });
    }

    public function random_password($lower, $upper, $digits, $special_characters)
    {
        $lower_case = "abcdefghijklmnopqrstuvwxyz";
        $upper_case = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $numbers = "1234567890";
        $symbols = "!@#$%&*-_.";
        
        $lower_case = str_shuffle($lower_case);
        $upper_case = str_shuffle($upper_case);
        $numbers = str_shuffle($numbers);
        $symbols = str_shuffle($symbols);
        
        $random_password = substr($lower_case, 0, $lower);
        $random_password .= substr($upper_case, 0, $upper);
        $random_password .= substr($numbers, 0, $digits);
        $random_password .= substr($symbols, 0, $special_characters);
 
        return  str_shuffle($random_password);
    }
}
