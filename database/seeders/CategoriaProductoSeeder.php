<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CategoriaProducto;

class CategoriaProductoSeeder extends Seeder
{
    public function run(): void
    {
        CategoriaProducto::updateOrCreate(['nombre' => 'Electrónica']);
        CategoriaProducto::updateOrCreate(['nombre' => 'Alimentos']);
        CategoriaProducto::updateOrCreate(['nombre' => 'Ferretería']);
        CategoriaProducto::updateOrCreate(['nombre' => 'Ropa']);
    }
}
