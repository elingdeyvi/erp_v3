# VERTAB ERP (Laravel 12) — Fase 1

Migración del ERP Vertab desde **Yii2** (`erp_v2`) hacia **Laravel 12 + Inertia Vue + AdminLTE**.

## Alcance Fase 1 (completado)

- Catálogos: clientes, productos, proveedores, unidades, departamentos, **ivas, monedas, centro_costos, configuracion**
- Operativos: ventas (RS), requisiciones, órdenes de compra, inventario, entradas, salidas
- Flujos de negocio: cancelar / firmar / enviar (OC, Req, Ventas) con Policies en servidor
- Stock: entradas/salidas con incremento/decremento y reversión al eliminar; inventario editable
- Roles Spatie + Policies de negocio (OC / Requisiciones / Ventas)
- UI AdminLTE en español, marca **VERTAB ERP**

**Diferido a Fase 2+:** laboratorio, CXC, remisiones, facturación, control de ventas, calidad documental, solicitudes almacén/logística, PDF/Excel.

## Stack

- Laravel 12, Breeze (Inertia + Vue 3), AdminLTE 4
- Spatie Laravel Permission
- MySQL por defecto (misma BD que Yii2: `vertab` en puerto `3307`); dump legado en `database/sql/dbs8924845.sql`

## Login demo

Password de todos: `password`

| Usuario | Rol / área |
|---------|------------|
| `admin@vertab.com` | Admin (superadmin) |
| `direccion@vertab.com` | Dirección general |
| `ventas@vertab.com` | Ventas |
| `compras@vertab.com` | Compras |
| `almacen@vertab.com` | Almacén |
| `produccion@vertab.com` | Producción |
| `contabilidad@vertab.com` | Contabilidad |
| `logistica@vertab.com` | Logística |
| `laboratorio@vertab.com` | Laboratorio |
| `calidad@vertab.com` | QHSE / Calidad |
| `rh@vertab.com` | Recursos humanos |
| `recepcion@vertab.com` | Recepción |
| `mantenimiento@vertab.com` | Mantenimiento |

Los seeders cargan catálogos y documentos de ejemplo inspirados en el dump `database/sql/dbs8924845.sql` (clientes KRAP, productos VOS-ALM*, proveedores reales, venta RS, requisiciones, OC, entrada y salida).

Logo: `public/branding/logo.png` (origen Yii2 `web/img/logos/logo.png`).

## Cómo correr

```bash
cd C:\proyecto_personal\personales\erp-v3
composer install
pnpm install   # o npm install (si npm falla por NVM, usar pnpm)
cp .env.example .env   # si aplica
php artisan key:generate
# MySQL: DB_HOST=127.0.0.1 DB_PORT=3306 DB_DATABASE=vertab (XAMPP; erp_v2 usaba 3307)
# Crear BD vacía `vertab` o importar dump y luego migrar/seed según convenga
php artisan migrate --seed
pnpm run build
php artisan serve
```

Abrir `http://127.0.0.1:8000` e iniciar sesión con `admin@vertab.com` / `password`.

## Documentación

- Reglas de negocio: `docs/reglas_negocio_modulos_criticos.md`
- Resumen migración: `docs/MIGRACION_YII2.md`
- Dump legado: `database/sql/dbs8924845.sql` (import MySQL futuro)
