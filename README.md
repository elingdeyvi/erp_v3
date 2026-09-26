# ObraLink ERP (Laravel 12)

ERP de cadena de suministro orientado a obras/proyectos. Stack: **Laravel 12 + Inertia Vue + AdminLTE**.

## Marca demo

- Empresa: **ObraLink Construcciones S.A. de C.V.**
- Producto: **ObraLink ERP**
- Login demo: `admin@obralink.demo` / `password`

## Historia demo (datos coincidentes)

Tras `php artisan db:seed`, el proyecto **OL-CORREDOR-SUR** atraviesa toda la cadena:

| Etapa | Módulo | Qué ver |
|-------|--------|---------|
| 5 | Proyectos | Corredor Sur (35%) + Planta Norte (12%) |
| 7 | Ventas | RS del mismo proyecto / cliente Constructora Golfo del Sur |
| 2 | Requisiciones | Req material frente Corredor Sur |
| 2 | Cotizaciones | 2 ofertas (Acero Sureste seleccionada, Materiales Tabasco descartada) + 1 abierta en Planta Norte |
| 2 | Órdenes compra | OC desde cotización seleccionada + pago parcial 50% |
| 4 | Entradas | Recepción parcial validada vs esa OC |
| 4 | Salidas | Despacho a frente Corredor Sur |
| 4 | Inventario | Stock actualizado por entrada/salida |

## Usuarios demo

| Email | Rol |
|-------|-----|
| `admin@obralink.demo` | Admin |
| `direccion@obralink.demo` | Dirección general |
| `ventas@obralink.demo` | Ventas |
| `compras@obralink.demo` | Compras |
| `almacen@obralink.demo` | Almacén |
| `produccion@obralink.demo` | Producción |
| `contabilidad@obralink.demo` | Contabilidad |
| … | (resto de roles `@obralink.demo`) |

Contraseña de todos: `password`

## Arranque

```bash
composer install
cp .env.example .env   # APP_NAME="ObraLink ERP"
php artisan key:generate
# MySQL: DB_DATABASE=vertab (o la que uses)
php artisan migrate --seed
npm install && npm run build
php artisan serve --port=8001
```

Abrir `http://127.0.0.1:8001` con `admin@obralink.demo` / `password`.

App móvil Capacitor: [`mobile/`](mobile/README.md) — `com.obralink.erp`.
