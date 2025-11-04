<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoTransaccion extends Model
{
    use HasFactory;
    protected $table = 'documento_transaccion';
    protected $primaryKey = 'transaccion_id'; // Clave primaria
    public $incrementing = false;
    public $timestamps = false; // No tiene timestamps

    protected $fillable = [
        'transaccion_id',
        'documento_id',
    ];
}