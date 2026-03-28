<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    use ApiResponse;

    public function register(UserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'fecha_registro' => now(),
        ]);

        return $this->successResponse(
            new UserResource($user),
            'Usuario creado',
            201
        );
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth('api')->attempt($credentials)) {
            return $this->errorResponse('Credenciales inválidas', 401);
        }

        return $this->successResponse([
            'token' => $token,
            'type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60
        ], 'Login successful');
    }

    public function me()
    {
        return $this->successResponse(
            new UserResource(auth()->user()),
            'Usuario autenticado');
    }

    public function logout()
    {
        auth()->logout();
        return $this->successResponse(null, 'Sesión cerrada');
    }
}
