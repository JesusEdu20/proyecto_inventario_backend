<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permiso;

class PermisoSeeder extends Seeder
{
    public function run(): void
    {
        $permisos = [
            // Usuarios
            ['nombre' => 'ver-usuarios', 'descripcion' => 'Ver lista de usuarios'],
            ['nombre' => 'crear-usuarios', 'descripcion' => 'Crear nuevos usuarios'],
            ['nombre' => 'editar-usuarios', 'descripcion' => 'Editar usuarios existentes'],
            ['nombre' => 'eliminar-usuarios', 'descripcion' => 'Eliminar usuarios'],
            
            // Roles
            ['nombre' => 'ver-roles', 'descripcion' => 'Ver lista de roles y permisos'],
            ['nombre' => 'crear-roles', 'descripcion' => 'Crear nuevos roles'],
            ['nombre' => 'editar-roles', 'descripcion' => 'Editar roles y asignar permisos'],
            ['nombre' => 'eliminar-roles', 'descripcion' => 'Eliminar roles'],
            
            // Productos
            ['nombre' => 'ver-productos', 'descripcion' => 'Ver lista de productos'],
            ['nombre' => 'crear-productos', 'descripcion' => 'Crear nuevos productos'],
            ['nombre' => 'editar-productos', 'descripcion' => 'Editar productos'],
            ['nombre' => 'eliminar-productos', 'descripcion' => 'Eliminar productos'],
            
            // Documentos (Facturación)
            ['nombre' => 'ver-documentos', 'descripcion' => 'Ver facturas y compras'],
            ['nombre' => 'crear-ventas', 'descripcion' => 'Crear facturas de venta'],
            ['nombre' => 'crear-compras', 'descripcion' => 'Crear facturas de compra'],
            ['nombre' => 'anular-documentos', 'descripcion' => 'Anular facturas o compras'],
            
            // Inventario
            ['nombre' => 'ver-stock', 'descripcion' => 'Consultar el stock actual'],
            ['nombre' => 'ver-lotes', 'descripcion' => 'Ver y gestionar lotes'],
            ['nombre' => 'crear-lotes', 'descripcion' => 'Crear nuevos lotes'],
        ];

        foreach ($permisos as $permiso) {
            Permiso::updateOrCreate(['nombre' => $permiso['nombre']], $permiso);
        }
    }
}
