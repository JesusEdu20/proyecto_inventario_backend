<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {
        
        $this->call([
            AlmacenSeeder::class,
            CategoriaProductoSeeder::class,
            UnidadMedidaSeeder::class,
            MotivoTransaccionSeeder::class,
        ]);

        
        $this->call([
            PermisoSeeder::class,
            RolSeeder::class,      
            UserSeeder::class, 
        ]);

        // 3. (Opcional) Seeders de prueba
        // \App\Models\Tercero::factory(10)->create();
        // \App\Models\Producto::factory(50)->create();
    }
}
