<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Opcion;
use App\Models\OpcionPerfil;
use App\Models\OpcionUser;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use App\Services\UserValidation;
use App\Http\Controllers\PasswordController;
use Illuminate\Support\Facades\Http;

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

            return response()->json([
                'success' => true,
                'message' => 'Usuario registrado exitosamente',
                'user' => $user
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

        if (Auth::attempt(['user' => $request->user, 'password' => $request->password])) {

            $user = Auth::user();
            $token = [];

            $response = Http::post(env('APP_URL') . '/oauth/token', [
                'grant_type' => 'password',
                'client_id' => env('PASSPORT_PASSWORD_CLIENT_ID'),
                'client_secret' => env('PASSPORT_PASSWORD_SECRET'),
                'username' => $request->user,
                'password' => $request->password,
                'scope' => '',
            ]);

            $token = $response->json();

            // Refresh token
            $cookie = cookie(
                'refresh_token',
                $token['refresh_token'],
                900, // 15 Horas
                '/',
                null,
                false,   // Secure
                true,   // HttpOnly
                false   // SameSite=None
            );

            // Lógica menú component, pendiente lógica opcion_perfil y opcion_user
            $opciones = Opcion::all();
            $menu = [];

            foreach ($opciones as $item) {
                if ($item['padre'] == 0) {
                    $menu[] = $item;
                }
                if ($item['padre'] == 1) {
                    $hijos = [];
                    foreach ($opciones as $subItem) {
                        if ($subItem['padre'] == $item['id']) {
                            $hijos[] = $subItem;
                        }
                    }
                    $item['hijos'] = $hijos;
                    $menu[] = $item;
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Login exitoso',
                'token' => $token['access_token'],
                'user' => $user,
                'menu' => $menu
            ])->cookie($cookie);

        }
        else {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas.',
            ], 401);
        }
    }

    public function test() {
        $user = Auth::user();
        return $user;
    }

    // Refresh token
    public function refreshToken(Request $request)
    {
        $refreshToken = $request->cookie('refresh_token');
        
        if (!$refreshToken) {
            return response()->json(['success' => false, 'message' => 'El refresh token es necesario.'], 401);
        }

        $token = [];

        $response = Http::asForm()->post(env('APP_URL') . '/oauth/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
            'client_id' => env('PASSPORT_PASSWORD_CLIENT_ID'),
            'client_secret' => env('PASSPORT_PASSWORD_SECRET'),
            'scope' => '',
        ]);

        $token = $response->json();

        // Refresh token
        $cookie = cookie(
            'refresh_token',
            $token['refresh_token'],
            900, // 15 Horas
            '/',
            null,
            false,   // Secure
            true,   // HttpOnly
            false   // SameSite=None
        );

        return response()->json([
            'success' => true,
            'message' => 'Token renovado exitosamente.',
            'token' => $token['access_token']
        ])->cookie($cookie);
    }

    public function logout(Request $request)
    {
        // Opcional: Revocar el token en la base de datos si es necesario
        if ($request->user()) {
            $request->user()->token()->revoke();
        }

        // Eliminar la cookie del refresh_token
        $cookie = cookie('refresh_token', '', -1); // Expira en el pasado

        // Retornar respuesta para el frontend con la cookie eliminada
        return response()->json([
            'success' => true,
            'message' => 'Sesión cerrada correctamente.',
        ])->withCookie($cookie);
    }
}
