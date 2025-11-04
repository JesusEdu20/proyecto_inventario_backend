<?php

namespace App\Http\Controllers\Api\Inventario;

use App\Http\Controllers\Controller;
use App\Models\InventarioStock;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class InventarioStockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = InventarioStock::with([
            'almacen:id,nombre', 
            'lote.producto:id,nombre', 
            'lote.fechaVencimiento'
        ]);

        
        if ($request->has('almacen_id')) {
            $query->where('almacen_id', $request->almacen_id);
        }

        
        if ($request->has('producto_id')) {
            $query->whereHas('lote', function($q) use ($request) {
                $q->where('producto_id', $request->producto_id);
            });
        }
        
        
        $query->where('stock', '>', 0);

        return response()->json($query->paginate(25));
    }
    
    
    public function show(Request $request, $lote_id): JsonResponse
    {
         $stockPorAlmacen = InventarioStock::with('almacen:id,nombre')
            ->where('lote_id', $lote_id)
            ->where('stock', '>', 0)
            ->get();
            
        if ($stockPorAlmacen->isEmpty()) {
            return response()->json(['message' => 'No hay stock para el lote especificado.'], 404);
        }
        
        return response()->json($stockPorAlmacen);
    }

    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InventarioStock $inventarioStock)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InventarioStock $inventarioStock)
    {
        //
    }
}
