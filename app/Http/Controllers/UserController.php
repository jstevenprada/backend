<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Services\UserValidation;
use App\Http\Controllers\PasswordController;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected $userValidation;

    public function __construct(UserValidation $userValidation)
    {
        $this->userValidation = $userValidation;
    }

    public function getUsers()
    {
        // $data = User::all();
        $data = User::select('users.id','user','name','email','perfil.descripcion as perfil','perfil.id as perfil_id')
        ->join('perfil','users.perfil_id','=','perfil.id')->get();
        return response()->json([
            'success' => true,
            'message' => 'Usuarios cargados exitosamente.',
            'users' => $data
        ], 200);
    }

    public function updatePassword(Request $request)
    {
        $validator = $this->userValidation->validateUpdatePassword($request->all());
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        try {
            $id = $request->id;
            $user = User::find($id);
            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Contraseña actualizada correctamente.'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateUser(Request $request)
    {
        $validator = $this->userValidation->validateUpdate($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        $id = $request->id;

        try {
            $user = User::find($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->perfil_id = $request->perfil_id;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Usuario actualizado exitosamente.'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteUser(Request $request)
    {
        try {
            $id = $request->id;
            $user = User::find($id);
            $user->delete();
            return response()->json([
                'success' => true,
                'message' => 'Usuario eliminado.'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function recovery(Request $request, PasswordController $passwordController)
    {
        // Validación de los datos
        $validator = $this->userValidation->validateRecovery($request->all());

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        $userReq = $request->user;
        $emailReq = $request->email;

        try {
            // Buscar un único usuario
            $user = User::where('user', $userReq)->where('email', $emailReq)->first();

            if (!$user) {
                throw new Exception('Usuario no encontrado. Los datos no coinciden.');
            }

            // Genera la nueva contraseña
            $pwd = $passwordController->random_password(3, 3, 2, 2);

            // Actualiza el usuario con la nueva contraseña
            $user->password = Hash::make($pwd);
            $user->save();

            // Envía la contraseña al correo del usuario
            $passwordController->enviarContraseñaTemporal($emailReq, $pwd);

            return response()->json([
                'success' => true,
                'message' => 'Contraseña enviada exitosamente.'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
