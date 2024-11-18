<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use App\Services\UserValidation;
use App\Http\Controllers\PasswordController;

class AuthController extends Controller
{
    protected $userValidation;

    public function __construct(UserValidation $userValidation)
    {
        $this->userValidation = $userValidation;
    }

    // user registration
    public function register(Request $request, PasswordController $passwordController)
    {
        $validator = $this->userValidation->validateRegisterData($request->all());

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 422);
        }

        try {

            $pwd = $passwordController->random_password(3,3,2,2);
            $email = $request->email;

            $user = User::create([
                'user' => $request->user,
                'password' => Hash::make($pwd),
                'name' => $request->name,
                'perfil_id' => $request->perfil_id,
                'email' => $email,
            ]);

            $passwordController->enviarContraseñaTemporal($email,$pwd);

            // $token = $user->createToken('auth_token')->accessToken;

            return response()->json([
                'success' => true,
                'message' => 'Usuario registrado exitosamente',
                'user' => $user
                // 'token' => $token,
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Login
    public function login(Request $request)
    {
        $validator = $this->userValidation->validateLoginData($request->only('user', 'password'));

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        $credentials = $request->only('user', 'password');

        $user = User::where('user', $credentials['user'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
        return response()->json(['success' => false, 'message' => 'Credenciales inválidas'], 401);
        }

        $token = $user->createToken('auth_token')->accessToken;

        // Refresh token
        $refreshToken = Str::random(60); 
        $cookie = cookie(
            'refresh_token',
            $refreshToken,
            43200, // 30 días
            '/',
            null,
            false,   // Secure
            true,   // HttpOnly
            false   // SameSite=None
        );

        return response()->json([
            'success' => true,
            'message' => 'Login exitoso',
            'user' => $user,
            'token' => $token,
        ])->cookie($cookie);
    }

    // Refresh token
    public function refreshToken(Request $request)
    {
        $refreshToken = $request->cookie('refresh_token');

        if (!$refreshToken) {
            return response()->json(['message' => 'Refresh token missing'], 401);
        }

        // Generate new access token
        $newAccessToken = $this->generateAccessToken($refreshToken);

        return response()->json([
            'access_token' => $newAccessToken,
        ]);
    }
}
