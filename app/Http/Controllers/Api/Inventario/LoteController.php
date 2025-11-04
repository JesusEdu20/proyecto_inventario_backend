<?php

namespace App\Http\Controllers\Api\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Lote;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class LoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        
        $lotes = Lote::with(['producto:id,nombre', 'proveedor:id,nombre', 'fechaVencimiento'])
                     ->paginate(20);
        return response()->json($lotes);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'producto_id' => 'required|exists:producto,id',
            'tercero_id' => 'nullable|exists:tercero,id', 
            'codigo_lote' => 'nullable|string|max:50|unique:lote',
            'fecha_vencimiento' => 'sometimes|nullable|date|after:today', // 1:1
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $datos = $validator->validated();

        $lote = DB::transaction(function () use ($datos) {
            
            
            $lote = Lote::create([
                'producto_id' => $datos['producto_id'],
                'tercero_id' => $datos['tercero_id'] ?? null,
                'codigo_lote' => $datos['codigo_lote'] ?? null,
            ]);

            
            if (!empty($datos['fecha_vencimiento'])) {
                $lote->fechaVencimiento()->create([
                    'fecha' => $datos['fecha_vencimiento']
                ]);
            }
            
            return $lote;
        });

        $lote->load(['producto:id,nombre', 'proveedor:id,nombre', 'fechaVencimiento']);
        return response()->json($lote, 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(Lote $lote): JsonResponse
    {
         $lote->load(['producto', 'proveedor', 'fechaVencimiento', 'stock.almacen']);
         return response()->json($lote);
    }

    public function update(Request $request, Lote $lote): JsonResponse
    {
       
        $validator = Validator::make($request->all(), [
            'producto_id' => 'sometimes|required|exists:producto,id',
            'tercero_id' => 'sometimes|nullable|exists:tercero,id',
            'codigo_lote' => 'sometimes|nullable|string|max:50|unique:lote,codigo_lote,'.$lote->id,
            'fecha_vencimiento' => 'sometimes|nullable|date|after:today',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $datos = $validator->validated();
        
        DB::transaction(function () use ($lote, $datos, $request) {
            $lote->update($request->except('fecha_vencimiento'));
            
            if ($request->has('fecha_vencimiento')) {
                 
                 $lote->fechaVencimiento()->updateOrCreate(
                     ['lote_id' => $lote->id], 
                     ['fecha' => $datos['fecha_vencimiento']] 
                 );
            }
        });
        
        $lote->load(['producto', 'proveedor', 'fechaVencimiento']);
        return response()->json($lote);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lote $lote)
    {
        //
    }
}
