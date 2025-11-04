<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Almacen extends Model
{
    use HasFactory;
    protected $table = 'almacen';
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = ['nombre'];

    public function stock(): HasMany
    {
        return $this->hasMany(InventarioStock::class);
    }

    public function transacciones(): HasMany
    {
        return $this->hasMany(InventarioTransaccion::class);
    }
}