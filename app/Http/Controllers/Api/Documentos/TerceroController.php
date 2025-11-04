<?php

namespace App\Http\Controllers\Api\Documentos;

use App\Http\Controllers\Controller;
use App\Models\Tercero;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TerceroController extends Controller
{
    
    public function index(Request $request): JsonResponse
    {
        $query = Tercero::query();

        if ($request->has('tipo')) {
            $tipo = $request->tipo;
            $query->where('tipo', $tipo);
        }

        return response()->json($query->paginate(20));
    }
    

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'documento' => 'required|string|max:9',
            'prefijo' => ['required', Rule::in(['J', 'V', 'G', 'E'])],
            'nombre' => 'required|string|max:100',
            'tipo' => ['required', Rule::in(['proveedor', 'cliente'])],
           
            Rule::unique('tercero')->where(function ($query) use ($request) {
                return $query->where('prefijo', $request->prefijo)
                             ->where('documento', $request->documento);
            }),
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $tercero = Tercero::create($validator->validated());
        return response()->json($tercero, 201);
    }

    public function show(Tercero $tercero): JsonResponse
    {
        return response()->json($tercero);
    }

   

   public function update(Request $request, Tercero $tercero): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'documento' => 'sometimes|required|string|max:9',
            'prefijo' => ['sometimes', 'required', Rule::in(['J', 'V', 'G', 'E'])],
            'nombre' => 'sometimes|required|string|max:100',
            'tipo' => ['sometimes', 'required', Rule::in(['proveedor', 'cliente'])],
            Rule::unique('tercero')->ignore($tercero->id)->where(function ($query) use ($request, $tercero) {
                
                $prefijo = $request->prefijo ?? $tercero->prefijo;
                $documento = $request->documento ?? $tercero->documento;
                return $query->where('prefijo', $prefijo)
                             ->where('documento', $documento);
            }),
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $tercero->update($validator->validated());
        return response()->json($tercero);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tercero $tercero)
    {
        //
    }
}
