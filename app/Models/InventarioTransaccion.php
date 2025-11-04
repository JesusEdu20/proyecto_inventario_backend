<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class InventarioTransaccion extends Model
{
    use HasFactory;
    protected $table = 'inventario_transaccion';
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'almacen_id',
        'lote_id',
        'cantidad',
        'motivo_transaccion_id',
    ];

    public function almacen(): BelongsTo
    {
        return $this->belongsTo(Almacen::class);
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class);
    }

    public function motivo(): BelongsTo
    {
        return $this->belongsTo(MotivoTransaccion::class, 'motivo_transaccion_id');
    }

    // Relación clave: Una transacción puede pertenecer a un Documento (Factura)
    public function documentoComercial(): HasOneThrough
    {
        return $this->hasOneThrough(
            DocumentoComercial::class,
            DocumentoTransaccion::class,
            'transaccion_id', // Llave foránea en DocumentoTransaccion (tabla intermedia)
            'id',             // Llave foránea en DocumentoComercial (tabla final)
            'id',             // Llave local en InventarioTransaccion (esta tabla)
            'documento_id'  // Llave local en DocumentoTransaccion (tabla intermedia)
        );
    }
}