# Migración Yii2 → Laravel 12 (ObraLink ERP)

## Contexto

El ERP productivo vive en Yii2 (`erp_v2`). Esta base (`erp-v3`) es la **Fase 1** en Laravel 12 + Inertia Vue + AdminLTE.

## Checklist Fase 1

| Área | Estado |
|------|--------|
| Catálogos: clientes, productos, proveedores, unidades, departamentos | OK |
| Catálogos: ivas, monedas, centro_costos, configuracion | OK (CRUD + menú) |
| Ventas (RS) CRUD + enviar producción/almacén/lab/logística/contabilidad + finalizar | OK |
| Requisiciones CRUD + firmar / enviar compra / autorizar producción / cancelar | OK |
| Órdenes de compra CRUD + firmar solicita/autoriza/general + cancelar + rollback `cantidad_procesada` | OK |
| Inventario listado + edición cantidad/ubicación | OK |
| Entradas / Salidas create + show + destroy con stock | OK |
| Policies servidor (no solo ocultar botones en JS) | OK |
| Hub visual cadena de suministro (Dashboard 7 etapas) | OK |
| CRUD Usuarios + asignación roles Spatie (`admin.users`) | OK |
| MySQL (`ObraLink`; XAMPP `3306` / legado Yii2 `3307`) en `.env` | OK |

## Nota crítica: JS vs servidor

En Yii2, varias pantallas **ocultaban** botones de editar/eliminar en JS según `status`, firmas (`firma_autoriza`, `firma_general`) o flags (`enviar_compra`, `autoriza_produccion`).

Eso **no es seguridad**. En Laravel las mismas reglas se implementan en **Policies** (`OrdenCompraPolicy`, `RequisicionPolicy`, `VentaPolicy`) y se invocan con `$this->authorize()` en controladores. El UI solo refleja permisos; el servidor es la fuente de verdad.

## Matriz de roles (aproximación menús `left_*.php`)

| Rol | Permisos principales |
|-----|----------------------|
| Admin / direccion_general | Todos (incluye `catalogos.manage`) |
| ventas | ventas.*, clientes.*, productos.view, unidades.view, dashboard |
| compras | requisiciones.*, ordenes_compras.*, proveedores.*, productos.view, dashboard |
| contabilidad | ordenes_compras.view, ventas.view, dashboard |
| almacen | inventario.*, entradas.*, salidas.*, productos.view, dashboard |
| produccion | ventas.view, requisiciones.view/manage, ordenes_compras.view, dashboard |
| logistica, laboratorio(+aux), calidad, RH, recepcion, mantenimiento | dashboard + vistas limitadas |

Grupos conceptuales Yii2: `per_admin`, `per_ventas`, `per_produccion`, `per_compras`, `per_contabilidad`, `per_almacen`, `per_logistica`, `per_laboratorio`, `per_calidad`, `per_recursos_humanos`, `per_recepcion`, `per_mantenimiento`, `per_basico`.

## Campos de negocio preservados

- OC: `status`, `firma_autoriza`, `firma_solicita`, `firma_general`, `enviar_compra`
- Requisiciones: `status`, `enviar_compra`, `autoriza_produccion`, `enterado_compra`, `firma_solicita`
- Ventas: `finalizado`, `enviar_produccion`, `enviar_almacen`, `enviar_laboratorio`, `enviar_logistica`, `enviar_contabilidad`, etc.
- Tabla detalle OC: se mantiene el typo legado `destalles_ordenes_compras`

## Diferido (Fase 2+)

Laboratorio, CXC, remisiones, facturación, solicitudes almacén/logística, calidad documental, PDF/reportes, Excel proveedores y el resto del esquema de ~76 tablas.
