<?php

namespace App\Http\Controllers\Api\Seguridad;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $users = User::with('roles:id,nombre')->paginate(15);
        return response()->json($users);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'activo' => 'required|boolean',
            'roles' => 'sometimes|array', 
            'roles.*' => 'exists:rol,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $datos = $validator->validated();
        
        $user = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'activo' => $datos['activo'],
            'password' => Hash::make($datos['password']),
        ]);

        if (!empty($datos['roles'])) {
            $user->roles()->sync($datos['roles']); 
        }

        $user->load('roles:id,nombre');
        return response()->json($user, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id), 
            ],
            'password' => 'sometimes|nullable|string|min:8', 
            'activo' => 'sometimes|required|boolean',
            'roles' => 'sometimes|array',
            'roles.*' => 'exists:rol,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $datos = $validator->validated();
        
        
        $user->fill($request->except('password')); // Llena todo excepto la contraseña

        
        if ($request->filled('password')) {
            $user->password = Hash::make($datos['password']);
        }
        
        $user->save();

        if ($request->has('roles')) {
            $user->roles()->sync($datos['roles']); 
        }

        $user->load('roles:id,nombre');
        return response()->json($user);
    }

   
    public function destroy(User $user)
    {
        //
    }
}
