<?php

namespace App\Http\Controllers\Api\Seguridad;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index(): JsonResponse
    {
        $roles = Rol::with('permisos:id,nombre')->get();
        return response()->json($roles);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:50|unique:rol',
            'descripcion' => 'nullable|string|max:255',
            'permisos' => 'sometimes|array',
            'permisos.*' => 'exists:permiso,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $rol = Rol::create($validator->validated());

        if ($request->has('permisos')) {
            $rol->permisos()->sync($request->permisos);
        }

        $rol->load('permisos:id,nombre');
        return response()->json($rol, 201);
    }

    public function show(Rol $rol): JsonResponse
    {
        $rol->load('permisos:id,nombre');
        return response()->json($rol);
    }

    public function update(Request $request, Rol $rol): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('rol')->ignore($rol->id),
            ],
            'descripcion' => 'nullable|string|max:255',
            'permisos' => 'sometimes|array',
            'permisos.*' => 'exists:permiso,id',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $rol->update($validator->validated());

        if ($request->has('permisos')) {
            $rol->permisos()->sync($request->permisos);
        }

        $rol->load('permisos:id,nombre');
        return response()->json($rol);
    }

   
}
