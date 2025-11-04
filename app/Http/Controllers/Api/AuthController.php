<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{

    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', 
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'activo' => true, 
        ]);

        // rol por defecto
        // $user->roles()->attach(3); 

        return response()->json([
            'message' => 'Usuario registrado exitosamente.'
        ], 201);
    }

    
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        
        if (!Auth::attempt($validator->validated())) {
            return response()->json(['message' => 'Credenciales incorrectas.'], 401);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user->activo) {
            return response()->json(['message' => 'El usuario está inactivo.'], 403);
        }

        // Crea el token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user->load('roles:id,nombre') 
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada exitosamente.']);
    }

    public function userProfile(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->load('roles.permisos') 
        );
    }
}
