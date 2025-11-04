<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentoDetalle extends Model
{
    use HasFactory;
    protected $table = 'documento_detalle';
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'documento_id',
        'lote_id',
        'cantidad',
        'precio_unitario',
    ];

    public function documentoComercial(): BelongsTo
    {
        return $this->belongsTo(DocumentoComercial::class, 'documento_id');
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class);
    }
}