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
            'cotizaciones.view', 'cotizaciones.manage',
            'pagos.manage',
            'proyectos.view', 'proyectos.manage',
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
            'cotizaciones.view', 'cotizaciones.manage',
            'pagos.manage',
            'proyectos.view',
            'proveedores.view', 'proveedores.manage', 'proveedores.*',
            'productos.view',
        ]);

        Role::findByName('contabilidad')->syncPermissions([
            'dashboard.view',
            'ordenes_compras.view',
            'pagos.manage',
            'cotizaciones.view',
            'ventas.view',
        ]);

        Role::findByName('almacen')->syncPermissions([
            'dashboard.view',
            'inventario.view', 'inventario.manage',
            'entradas.view', 'entradas.manage',
            'salidas.view', 'salidas.manage',
            'proyectos.view',
            'productos.view',
        ]);

        Role::findByName('produccion')->syncPermissions([
            'dashboard.view',
            'ventas.view',
            'requisiciones.view', 'requisiciones.manage',
            'ordenes_compras.view',
            'proyectos.view', 'proyectos.manage',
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
            ['email' => 'admin@obralink.demo', 'name' => 'Administrador ObraLink', 'role' => 'Admin', 'superadmin' => true],
            ['email' => 'direccion@obralink.demo', 'name' => 'Juan José Antonio Zuñiga', 'role' => 'direccion_general', 'superadmin' => false],
            ['email' => 'ventas@obralink.demo', 'name' => 'Usuario Ventas', 'role' => 'ventas', 'superadmin' => false],
            ['email' => 'compras@obralink.demo', 'name' => 'Candy Degyyes Peralta', 'role' => 'compras', 'superadmin' => false],
            ['email' => 'almacen@obralink.demo', 'name' => 'Santiago Perez Melo', 'role' => 'almacen', 'superadmin' => false],
            ['email' => 'produccion@obralink.demo', 'name' => 'Edgar Rodriguez Flores', 'role' => 'produccion', 'superadmin' => false],
            ['email' => 'contabilidad@obralink.demo', 'name' => 'Angeles Castañeda Ochoa', 'role' => 'contabilidad', 'superadmin' => false],
            ['email' => 'logistica@obralink.demo', 'name' => 'Guillermo Naranjo Arias', 'role' => 'logistica', 'superadmin' => false],
            ['email' => 'laboratorio@obralink.demo', 'name' => 'Yarali Garcia Casango', 'role' => 'laboratorio', 'superadmin' => false],
            ['email' => 'calidad@obralink.demo', 'name' => 'Carlos Michel Montejo', 'role' => 'calidad', 'superadmin' => false],
            ['email' => 'rh@obralink.demo', 'name' => 'Yazmin Patricia Murillo', 'role' => 'recursos_humanos', 'superadmin' => false],
            ['email' => 'recepcion@obralink.demo', 'name' => 'Sarai Priego', 'role' => 'recepcion', 'superadmin' => false],
            ['email' => 'mantenimiento@obralink.demo', 'name' => 'Mantenimiento ObraLink', 'role' => 'mantenimiento', 'superadmin' => false],
        ];

        foreach ($demoUsers as $data) {
            $legacyEmails = [
                str_replace('@obralink.demo', '@vertab.com', $data['email']),
                str_replace('@obralink.demo', '@ObraLink.com', $data['email']),
            ];
            foreach ($legacyEmails as $legacyEmail) {
                User::query()->where('email', $legacyEmail)->update(['email' => $data['email']]);
            }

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
