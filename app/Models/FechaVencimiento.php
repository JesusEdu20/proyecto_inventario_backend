<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FechaVencimiento extends Model
{
    use HasFactory;
    protected $table = 'fecha_vencimiento';
    protected $primaryKey = 'lote_id'; // Clave primaria es la foránea
    public $incrementing = false; // No es autoincremental
    public $timestamps = false; // No tiene timestamps

    protected $fillable = [
        'lote_id',
        'fecha',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class);
    }
}