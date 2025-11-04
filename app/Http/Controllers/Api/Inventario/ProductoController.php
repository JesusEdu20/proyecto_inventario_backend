<?php

namespace App\Http\Controllers\Api\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        
        $productos = Producto::with(['categoria', 'unidadMedida'])->paginate(15);
        
        return response()->json($productos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:250',
            'unidad_medida_id' => 'required|exists:unidad_medida,id',
            'categoria_producto_id' => 'required|exists:categoria_producto,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422); 
        }

       
        $producto = Producto::create($validator->validated());

        
        $producto->load(['categoria', 'unidadMedida']);
        return response()->json($producto, 201); 
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto): JsonResponse
    {
        
        $producto->load(['categoria', 'unidadMedida']);
        
        return response()->json($producto);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto): JsonResponse
    {
        
        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|required|string|max:250',
            'unidad_medida_id' => 'sometimes|required|exists:unidad_medida,id',
            'categoria_producto_id' => 'sometimes|required|exists:categoria_producto,id',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        
        $producto->update($validator->validated());

        $producto->load(['categoria', 'unidadMedida']);
        return response()->json($producto);
    }

    /**
     * Remove the specified resource from storage.
     */
    /* public function destroy(Producto $producto): JsonResponse
    {
        try {
            $producto->delete();
        } catch (\Exception $e) {
            
            return response()->json([
                'error' => 'No se puede eliminar el producto, puede tener lotes asociados.'
            ], 409); 
        }
        
        return response()->json(null, 204); 
    } */
}
