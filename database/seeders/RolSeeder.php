<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rol;
use App\Models\Permiso;

class RolSeeder extends Seeder
{
    public function run(): void
    {
       
        $adminRol = Rol::updateOrCreate(
            ['nombre' => 'Administrador'],
            ['descripcion' => 'Acceso total al sistema']
        );
        
        
        $adminRol->permisos()->sync(Permiso::all()->pluck('id'));

        
        $operadorRol = Rol::updateOrCreate(
            ['nombre' => 'Operador Inventario'],
            ['descripcion' => 'Gestiona productos, lotes y stock']
        );
        
        $permisosOperador = Permiso::where('nombre', 'like', '%productos%')
                                   ->orWhere('nombre', 'like', '%lotes%')
                                   ->orWhere('nombre', 'like', '%stock%')
                                   ->pluck('id');
        $operadorRol->permisos()->sync($permisosOperador);
        
        
        $vendedorRol = Rol::updateOrCreate(
            ['nombre' => 'Vendedor'],
            ['descripcion' => 'Crea facturas de venta y consulta stock']
        );
        
        $permisosVendedor = Permiso::whereIn('nombre', [
            'crear-ventas', 
            'ver-documentos', 
            'ver-stock', 
            'ver-productos'
        ])->pluck('id');
        $vendedorRol->permisos()->sync($permisosVendedor);
    }
}
