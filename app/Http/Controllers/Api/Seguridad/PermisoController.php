<?php

namespace App\Http\Controllers\Api\Seguridad;

use App\Http\Controllers\Controller;
use App\Models\Permiso;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;

class PermisoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(Permiso::all());
    }

   
    /**
     * Display the specified resource.
     */
    public function show(Permiso $permiso): JsonResponse
    {
        return response()->json($permiso);
    }
    
}
