<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tercero extends Model
{
    use HasFactory;
    protected $table = 'tercero';
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'documento',
        'prefijo',
        'nombre',
        'tipo',
    ];

    // Un tercero (cliente/prov) puede tener muchos documentos (facturas)
    public function documentosComerciales(): HasMany
    {
        return $this->hasMany(DocumentoComercial::class);
    }

    // Un tercero (proveedor) puede estar en muchos lotes
    public function lotes(): HasMany
    {
        return $this->hasMany(Lote::class);
    }
}