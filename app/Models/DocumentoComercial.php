<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class DocumentoComercial extends Model
{
    use HasFactory;
    protected $table = 'documento_comercial';
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'tipo',
        'tercero_id',
        'numero_documento',
    ];

    public function tercero(): BelongsTo
    {
        return $this->belongsTo(Tercero::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DocumentoDetalle::class, 'documento_id');
    }

  
    public function transaccionesInventario(): HasManyThrough
    {
        return $this->hasManyThrough(
            InventarioTransaccion::class,
            DocumentoTransaccion::class,
            'documento_id', 
            'id',             
            'id',            
            'transaccion_id'  
        );
    }
}