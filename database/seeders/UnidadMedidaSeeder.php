<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UnidadMedida;

class UnidadMedidaSeeder extends Seeder
{
    public function run(): void
    {
        UnidadMedida::updateOrCreate(['nombre' => 'Unidad']);
        UnidadMedida::updateOrCreate(['nombre' => 'Kg']);
        UnidadMedida::updateOrCreate(['nombre' => 'Litro']);
        UnidadMedida::updateOrCreate(['nombre' => 'Metro']);
        UnidadMedida::updateOrCreate(['nombre' => 'Caja']);
    }
}
