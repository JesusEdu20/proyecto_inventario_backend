<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Rol;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@proyecto.com'],
            [
                'name' => 'Admin General',
                'password' => Hash::make('password'), // ¡Cambia esto en producción!
                'activo' => true
            ]
        );
        
        
        $adminRol = Rol::where('nombre', 'Administrador')->first();
        if ($adminRol) {
            $adminUser->roles()->sync([$adminRol->id]);
        }

        
        $vendedorUser = User::updateOrCreate(
            ['email' => 'vendedor@proyecto.com'],
            [
                'name' => 'Usuario Vendedor',
                'password' => Hash::make('password'),
                'activo' => true
            ]
        );
        
        $vendedorRol = Rol::where('nombre', 'Vendedor')->first();
        if ($vendedorRol) {
            $vendedorUser->roles()->sync([$vendedorRol->id]);
        }
    }
}
