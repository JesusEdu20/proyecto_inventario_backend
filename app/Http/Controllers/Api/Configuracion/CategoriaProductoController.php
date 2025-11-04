<?php

namespace App\Http\Controllers\Api\Configuracion;

use App\Http\Controllers\Controller;
use App\Models\CategoriaProducto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CategoriaProductoController extends Controller
{
    
    public function index(): JsonResponse
    {
        return response()->json(CategoriaProducto::all());
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:50|unique:categoria_producto',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $categoria = CategoriaProducto::create($validator->validated());
        return response()->json($categoria, 201);
    }

    public function show(CategoriaProducto $categoriaProducto): JsonResponse
    {
        return response()->json($categoriaProducto);
    }

    public function update(Request $request, CategoriaProducto $categoriaProducto): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('categoria_producto')->ignore($categoriaProducto->id),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $categoriaProducto->update($validator->validated());
        return response()->json($categoriaProducto);
    }

}
