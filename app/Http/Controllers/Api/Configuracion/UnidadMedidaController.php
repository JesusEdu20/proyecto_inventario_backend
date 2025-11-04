<?php

namespace App\Http\Controllers\Api\Configuracion;

use App\Http\Controllers\Controller;
use App\Models\UnidadMedida;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UnidadMedidaController extends Controller
{
    
    public function index(): JsonResponse
    {
        return response()->json(UnidadMedida::all());
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:10|unique:unidad_medida',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $unidad = UnidadMedida::create($validator->validated());
        return response()->json($unidad, 201);
    }

    public function show(UnidadMedida $unidadMedida): JsonResponse
    {
        return response()->json($unidadMedida);
    }

    
    public function update(Request $request, UnidadMedida $unidadMedida): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => [
                'sometimes',
                'required',
                'string',
                'max:10',
                Rule::unique('unidad_medida')->ignore($unidadMedida->id),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $unidadMedida->update($validator->validated());
        return response()->json($unidadMedida);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UnidadMedida $unidadMedida)
    {
        //
    }
}
