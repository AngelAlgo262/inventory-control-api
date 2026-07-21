<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Resetear la caché de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $guard = 'web';

        // 2. Lista de Permisos
        $permissions = [
            'usuarios.ver',
            'usuarios.crear',
            'usuarios.editar',
            'usuarios.eliminar',
            
            'productos.ver',
            'productos.crear',
            'productos.editar',
            'productos.eliminar',
            'categorias.gestionar',

            'ventas.crear',
            'ventas.ver',
            'ventas.cancelar',

            'compras.gestionar',
            'regularizaciones.gestionar',

            'dashboard.ver_metricas',
            'reportes.gestionar',
        ];

        // Crear permisos asegurando guard
        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(
                ['name' => $permissionName, 'guard_name' => $guard]
            );
        }

        // 3. Rol: VENDEDOR (Le pasamos el arreglo directo de strings, Spatie lo resuelve solo)
        $roleVendedor = Role::firstOrCreate(['name' => 'vendedor', 'guard_name' => $guard]);
        $roleVendedor->syncPermissions([
            'productos.ver',
            'ventas.crear',
            'ventas.ver',
        ]);

        // 4. Rol: SUPERVISOR (Asignar todos los permisos creados)
        $roleSupervisor = Role::firstOrCreate(['name' => 'supervisor', 'guard_name' => $guard]);
        $roleSupervisor->syncPermissions($permissions);

        // 5. Rol: DEMO
        $roleDemo = Role::firstOrCreate(['name' => 'demo', 'guard_name' => $guard]);
        $roleDemo->syncPermissions($permissions);

        // 👤 USUARIO SUPERVISOR (Karen)
        $supervisor = User::updateOrCreate(
            ['email' => 'arizaga@ic.com'],
            [
                'name' => 'Karen Arizaga',
                'password' => Hash::make('Root2026!'),
                'email_verified_at' => now(),
            ]
        );
        $supervisor->assignRole($roleSupervisor);

        // 👤 USUARIO DEMO
        $demoUser = User::updateOrCreate(
            ['email' => 'demo@ic.com'],
            [
                'name' => 'Usuario Demo 30Min',
                'password' => Hash::make('Demo.123'),
                'email_verified_at' => now(),
            ]
        );
        $demoUser->assignRole($roleDemo);
    }
}