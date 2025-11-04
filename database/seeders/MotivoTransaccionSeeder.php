<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MotivoTransaccion;
use Illuminate\Support\Facades\DB;

class MotivoTransaccionSeeder extends Seeder
{
    public function run(): void
    {
        
        MotivoTransaccion::updateOrCreate(
            ['nombre' => 'Venta de Mercancía'],
            ['tipo' => 'salida']
        );
        
        MotivoTransaccion::updateOrCreate(
            ['nombre' => 'Compra de Mercancía'],
            ['tipo' => 'entrada']
        );
        
        MotivoTransaccion::updateOrCreate(
            ['nombre' => 'Ajuste de Inventario (Salida)'],
            ['tipo' => 'salida']
        );
        
        MotivoTransaccion::updateOrCreate(
            ['nombre' => 'Ajuste de Inventario (Entrada)'],
            ['tipo' => 'entrada']
        );
    }
}
