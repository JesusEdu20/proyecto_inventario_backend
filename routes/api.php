<?php

use Illuminate\Support\Facades\Route;

// --- Controladores ---
use App\Http\Controllers\Api\AuthController;

// Configuracion
use App\Http\Controllers\Api\Configuracion\CategoriaProductoController;
use App\Http\Controllers\Api\Configuracion\MotivoTransaccionController;
use App\Http\Controllers\Api\Configuracion\UnidadMedidaController;

// Documentos
use App\Http\Controllers\Api\Documentos\DocumentoComercialController;
use App\Http\Controllers\Api\Documentos\TerceroController;

// Inventario
use App\Http\Controllers\Api\Inventario\AlmacenController;
use App\Http\Controllers\Api\Inventario\InventarioStockController;
use App\Http\Controllers\Api\Inventario\LoteController;
use App\Http\Controllers\Api\Inventario\ProductoController;

// Seguridad
use App\Http\Controllers\Api\Seguridad\PermisoController;
use App\Http\Controllers\Api\Seguridad\RolController;
use App\Http\Controllers\Api\Seguridad\UsuarioController;


/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS DE AUTENTICACIÓN
|--------------------------------------------------------------------------
|
| Rutas para registrarse e iniciar sesión. No requieren autenticación.
|
*/

Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS
|--------------------------------------------------------------------------
|
| Estas rutas requieren un token de autenticación válido (Sanctum).
|
*/
Route::middleware('auth:sanctum')->group(function () {
    

    // --- Autenticación ---
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user-profile', [AuthController::class, 'userProfile']);
    Route::post('/register', [AuthController::class, 'register']);

    /*
    |----------------------------------------------------------------------
    | Módulo de Configuración
    |----------------------------------------------------------------------
    */
    Route::prefix('configuracion')->group(function () {
        Route::apiResource('categorias-producto', CategoriaProductoController::class);
        Route::apiResource('unidades-medida', UnidadMedidaController::class);
        Route::apiResource('motivos-transaccion', MotivoTransaccionController::class);
    });
    
    /*
    |----------------------------------------------------------------------
    | Módulo de Inventario
    |----------------------------------------------------------------------
    */
    Route::prefix('inventario')->group(function () {
        Route::apiResource('productos', ProductoController::class);
        Route::apiResource('lotes', LoteController::class);
        Route::apiResource('almacenes', AlmacenController::class);
        
        // solo lectura (se actualiza por triggers)
        Route::get('stock', [InventarioStockController::class, 'index']);
        Route::get('stock/lote/{lote_id}', [InventarioStockController::class, 'show']);
    });

    /*
    |----------------------------------------------------------------------
    | Módulo de Documentos (Facturación)
    |----------------------------------------------------------------------
    */
    Route::prefix('documentos')->group(function () {
        Route::apiResource('terceros', TerceroController::class);
        Route::apiResource('documentos-comerciales', DocumentoComercialController::class)
             ->parameters(['documentos-comerciales' => 'documentoComercial']);
    });

    /*
    |----------------------------------------------------------------------
    | Módulo de Seguridad
    |----------------------------------------------------------------------
    */
    Route::prefix('seguridad')->group(function () {
        Route::apiResource('usuarios', UsuarioController::class)
             ->parameters(['usuarios' => 'user']); 
        
        Route::apiResource('roles', RolController::class);
        
       
        Route::apiResource('permisos', PermisoController::class)->only(['index', 'show']);
    });

});