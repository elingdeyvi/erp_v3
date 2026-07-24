<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'clientes.view', 'clientes.manage', 'clientes.*',
            'productos.view', 'productos.manage', 'productos.*',
            'proveedores.view', 'proveedores.manage', 'proveedores.*',
            'unidades.view', 'unidades.manage', 'unidades.*',
            'departamentos.view', 'departamentos.manage', 'departamentos.*',
            'ventas.view', 'ventas.manage',
            'requisiciones.view', 'requisiciones.manage',
            'ordenes_compras.view', 'ordenes_compras.manage',
            'inventario.view', 'inventario.manage',
            'entradas.view', 'entradas.manage',
            'salidas.view', 'salidas.manage',
            'catalogos.manage',
            'admin.users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $all = Permission::all();

        $roles = [
            'Admin',
            'direccion_general',
            'ventas',
            'produccion',
            'compras',
            'contabilidad',
            'almacen',
            'logistica',
            'laboratorio',
            'laboratorio_aux',
            'calidad',
            'recursos_humanos',
            'recepcion',
            'mantenimiento',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        Role::findByName('Admin')->syncPermissions($all);
        Role::findByName('direccion_general')->syncPermissions($all);

        Role::findByName('ventas')->syncPermissions([
            'dashboard.view',
            'ventas.view', 'ventas.manage',
            'clientes.view', 'clientes.manage', 'clientes.*',
            'productos.view',
            'unidades.view',
        ]);

        Role::findByName('compras')->syncPermissions([
            'dashboard.view',
            'requisiciones.view', 'requisiciones.manage',
            'ordenes_compras.view', 'ordenes_compras.manage',
            'proveedores.view', 'proveedores.manage', 'proveedores.*',
            'productos.view',
        ]);

        Role::findByName('contabilidad')->syncPermissions([
            'dashboard.view',
            'ordenes_compras.view',
            'ventas.view',
        ]);

        Role::findByName('almacen')->syncPermissions([
            'dashboard.view',
            'inventario.view', 'inventario.manage',
            'entradas.view', 'entradas.manage',
            'salidas.view', 'salidas.manage',
            'productos.view',
        ]);

        Role::findByName('produccion')->syncPermissions([
            'dashboard.view',
            'ventas.view',
            'requisiciones.view', 'requisiciones.manage',
            'ordenes_compras.view',
        ]);

        $limited = [
            'dashboard.view',
            'ventas.view',
            'requisiciones.view',
            'productos.view',
        ];

        foreach (['logistica', 'laboratorio', 'laboratorio_aux', 'calidad', 'recursos_humanos', 'recepcion', 'mantenimiento'] as $roleName) {
            Role::findByName($roleName)->syncPermissions($limited);
        }

        $demoUsers = [
            ['email' => 'admin@vertab.com', 'name' => 'Administrador VERTAB', 'role' => 'Admin', 'superadmin' => true],
            ['email' => 'direccion@vertab.com', 'name' => 'Juan José Antonio Zuñiga', 'role' => 'direccion_general', 'superadmin' => false],
            ['email' => 'ventas@vertab.com', 'name' => 'Usuario Ventas', 'role' => 'ventas', 'superadmin' => false],
            ['email' => 'compras@vertab.com', 'name' => 'Candy Degyyes Peralta', 'role' => 'compras', 'superadmin' => false],
            ['email' => 'almacen@vertab.com', 'name' => 'Santiago Perez Melo', 'role' => 'almacen', 'superadmin' => false],
            ['email' => 'produccion@vertab.com', 'name' => 'Edgar Rodriguez Flores', 'role' => 'produccion', 'superadmin' => false],
            ['email' => 'contabilidad@vertab.com', 'name' => 'Angeles Castañeda Ochoa', 'role' => 'contabilidad', 'superadmin' => false],
            ['email' => 'logistica@vertab.com', 'name' => 'Guillermo Naranjo Arias', 'role' => 'logistica', 'superadmin' => false],
            ['email' => 'laboratorio@vertab.com', 'name' => 'Yarali Garcia Casango', 'role' => 'laboratorio', 'superadmin' => false],
            ['email' => 'calidad@vertab.com', 'name' => 'Carlos Michel Montejo', 'role' => 'calidad', 'superadmin' => false],
            ['email' => 'rh@vertab.com', 'name' => 'Yazmin Patricia Murillo', 'role' => 'recursos_humanos', 'superadmin' => false],
            ['email' => 'recepcion@vertab.com', 'name' => 'Sarai Priego', 'role' => 'recepcion', 'superadmin' => false],
            ['email' => 'mantenimiento@vertab.com', 'name' => 'Mantenimiento VERTAB', 'role' => 'mantenimiento', 'superadmin' => false],
        ];

        foreach ($demoUsers as $data) {
            $user = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'departamento_id' => null,
                    'status' => 1,
                    'superadmin' => $data['superadmin'],
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$data['role']]);
        }
    }
}
