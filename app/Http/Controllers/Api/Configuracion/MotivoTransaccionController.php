<?php

namespace App\Http\Controllers\Api\Configuracion;

use App\Http\Controllers\Controller;
use App\Models\MotivoTransaccion;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MotivoTransaccionController extends Controller
{
    
    public function index(): JsonResponse
    {
        return response()->json(MotivoTransaccion::all());
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:50|unique:motivo_transaccion',
            'tipo' => ['required', Rule::in(['salida', 'entrada'])],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $motivo = MotivoTransaccion::create($validator->validated());
        return response()->json($motivo, 201);
    }

    public function show(MotivoTransaccion $motivoTransaccion): JsonResponse
    {
        return response()->json($motivoTransaccion);
    }

    public function update(Request $request, MotivoTransaccion $motivoTransaccion): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('motivo_transaccion')->ignore($motivoTransaccion->id),
            ],
            'tipo' => ['sometimes', 'required', Rule::in(['salida', 'entrada'])],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $motivoTransaccion->update($validator->validated());
        return response()->json($motivoTransaccion);
    }
    
}
