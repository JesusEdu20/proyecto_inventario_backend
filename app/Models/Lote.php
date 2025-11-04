<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lote extends Model
{
    use HasFactory;
    protected $table = 'lote';
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'producto_id',
        'tercero_id', // Proveedor
        'codigo_lote',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Tercero::class, 'tercero_id');
    }

    public function fechaVencimiento(): HasOne
    {
        return $this->hasOne(FechaVencimiento::class);
    }

    public function stock(): HasMany
    {
        return $this->hasMany(InventarioStock::class);
    }

    public function transacciones(): HasMany
    {
        return $this->hasMany(InventarioTransaccion::class);
    }

    public function detallesDocumento(): HasMany
    {
        return $this->hasMany(DocumentoDetalle::class);
    }
}