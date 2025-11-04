<?php

namespace App\Http\Controllers\Api\Documentos;

use App\Http\Controllers\Controller;
use App\Models\DocumentoComercial;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\InventarioTransaccion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Lote;
use Exception;

class DocumentoComercialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'tipo' => 'sometimes|in:compra,venta', // Permite filtrar por tipo
        ]);

        $query = DocumentoComercial::with(['tercero:id,nombre', 'detalles.lote.producto:id,nombre']);

        if ($request->has('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        return response()->json($query->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'tipo' => 'required|in:compra,venta',
            'tercero_id' => 'required|exists:tercero,id',
            'numero_documento' => 'required|string|max:50|unique:documento_comercial,numero_documento,NULL,id,tipo,' . $request->tipo,

            'detalles' => 'required|array|min:1',

            'detalles.*.lote_id' => 'required_if:tipo,venta|exists:lote,id',
            'detalles.*.producto_id' => 'required_if:tipo,compra|exists:producto,id',
            'detalles.*.codigo_lote' => 'required_if:tipo,compra|string|max:50',
            'detalles.*.fecha_vencimiento' => 'sometimes|nullable|date|after_or_equal:today',

            'detalles.*.almacen_id' => 'required|exists:almacen,id',
            'detalles.*.cantidad' => 'required|numeric|min:0.01',
            'detalles.*.precio_unitario' => 'required|numeric|min:0',

            // IDs de los motivos 
            'motivo_venta_id' => 'required_if:tipo,venta|exists:motivo_transaccion,id',
            'motivo_compra_id' => 'required_if:tipo,compra|exists:motivo_transaccion,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }


        $datos = $validator->validated();
        $esVenta = ($datos['tipo'] == 'venta');
        $motivoId = $esVenta ? $datos['motivo_venta_id'] : $datos['motivo_compra_id'];

        try {

            $documento = DB::transaction(function () use ($datos, $esVenta, $motivoId) {


                $doc = DocumentoComercial::create([
                    'tipo' => $datos['tipo'],
                    'tercero_id' => $datos['tercero_id'],
                    'numero_documento' => $datos['numero_documento'],
                ]);

                foreach ($datos['detalles'] as $item) {
                    $loteId = null;

                    if ($esVenta) {
                        $loteId = $item['lote_id'];
                    } else {
                        
                        $lote = Lote::updateOrCreate(
                            [
                                'codigo_lote' => $item['codigo_lote']
                            ],
                            [
                                'producto_id' => $item['producto_id'],
                                'tercero_id' => $datos['tercero_id'], 
                            ]
                        );

                        if (!empty($item['fecha_vencimiento'])) {
                            $lote->fechaVencimiento()->updateOrCreate(
                                ['lote_id' => $lote->id], 
                                ['fecha' => $item['fecha_vencimiento']] 
                            );
                        }

                        $loteId = $lote->id; 
                    }

                    $doc->detalles()->create([
                        'lote_id' => $loteId,
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $item['precio_unitario'],
                    ]);


                    $transaccion = InventarioTransaccion::create([
                        'almacen_id' => $item['almacen_id'],
                        'lote_id' => $loteId,
                        'motivo_transaccion_id' => $motivoId,

                        'cantidad' => $esVenta ? -$item['cantidad'] : $item['cantidad'],
                    ]);


                    DB::table('documento_transaccion')->insert([
                        'transaccion_id' => $transaccion->id,
                        'documento_id' => $doc->id,
                    ]);
                }

                return $doc;
            });


            $documento->load(['tercero', 'detalles.lote.producto']);

            return response()->json($documento, 201);
        } catch (Exception $e) {

            return response()->json([
                'error' => 'Error al procesar el documento.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(DocumentoComercial $documentoComercial): JsonResponse
    {

        $documentoComercial->load([
            'tercero',
            'detalles.lote.producto.unidadMedida',
            'detalles.lote.fechaVencimiento',
            'transaccionesInventario.almacen'
        ]);
        return response()->json($documentoComercial);
    }

    /**
     * Update the specified resource in storage.
     */
    /* public function update(Request $request, DocumentoComercial $documentoComercial): JsonResponse
    {
         return response()->json(['message' => 'Actualización no implementada.'], 501);
    } */

    /**
     * Remove the specified resource from storage.
     */
    /* public function destroy(DocumentoComercial $documentoComercial): JsonResponse
    {
        return response()->json(['message' => 'Eliminación no implementada.'], 501);
    } */
}
