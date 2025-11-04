<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Almacen;

class AlmacenSeeder extends Seeder
{
    public function run(): void
    {
        Almacen::updateOrCreate(['nombre' => 'Almacén Principal']);
        Almacen::updateOrCreate(['nombre' => 'Almacén de Devoluciones']);
    }
}
