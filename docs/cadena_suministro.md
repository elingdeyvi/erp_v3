# Cadena de suministro — ObraLink ERP

Modelo de negocio orientado a proyectos (obras). Objetivo: cadena coordinada, trazable y eficiente desde proveedores hasta el cliente, con mejora continua.

## Flujo principal (7 etapas)

| Paso | Fase | Estado ERP | Módulos / notas |
|------|------|------------|-----------------|
| 1 | PROVEEDORES | F1 activo | Proveedores, Productos/insumos |
| 2 | COMPRAS | F2.1 activo | Requisiciones → Cotizaciones → OC → Entrada (validación vs OC) → Pago MVP |
| 3 | TRANSPORTE | F2.2 | Rutas, GPS, combustible, paradas, entregas |
| 4 | ALMACÉN_Y_FRENTE | F1 activo | Inventario, Entradas, Salidas |
| 5 | EJECUCIÓN | F2.1 activo | **Proyecto/Obra** (`id_proyecto` + avance %). CC sigue disponible como catálogo |
| 6 | SUPERVISIÓN_Y_CALIDAD | F2 | Calidad, seguridad, especificaciones |
| 7 | CLIENTE | F1 activo | Clientes, Ventas (RS) + flujos enviar/finalizar |

## Logística inversa (F2)

Origen: materiales sobrantes y residuos tras ejecución.

| Ruta | Descripción |
|------|-------------|
| Reutilización | Reasignar a otro frente/proyecto |
| Devolución | Retorno a proveedor (nota de crédito) |
| Reciclaje | Procesamiento de residuos |
| Disposición adecuada | Desecho normativo ambiental |

## JSON de referencia

```json
{
  "tipo_sistema": "Gestion_Cadena_Suministro_Proyectos",
  "objetivo": "Cadena coordinada, trazable y eficiente con mejora continua",
  "flujo_principal": [
    { "paso": 1, "fase": "PROVEEDORES", "insumos": ["Materiales", "Combustible", "Maquinaria", "Transporte", "Servicios_Especializados"] },
    { "paso": 2, "fase": "COMPRAS", "sub_flujo": ["Solicitud", "Cotizacion", "Evaluacion", "Autorizacion", "Orden_Compra", "Recepcion", "Validacion", "Pago"] },
    { "paso": 3, "fase": "TRANSPORTE", "variables_control": ["Ubicacion", "Rutas", "Tiempos", "Combustible", "Paradas", "Desviaciones", "Entregas"] },
    { "paso": 4, "fase": "ALMACEN_Y_FRENTE", "acciones": ["Recibir", "Verificar", "Registrar", "Almacenar", "Entregar_A_Frente"] },
    { "paso": 5, "fase": "EJECUCION", "proceso": "Transformacion_Recursos_A_Avance_Fisico" },
    { "paso": 6, "fase": "SUPERVISION_Y_CALIDAD", "controles": ["Supervision_Continua", "Control_Calidad", "Seguridad", "Cumplimiento_Especificaciones"] },
    { "paso": 7, "fase": "CLIENTE", "criterios_evaluacion": ["Calidad", "Tiempo", "Costo", "Seguridad", "Cumplimiento", "Avance_Obra"] }
  ],
  "logistica_inversa": {
    "origen": "Materiales_Sobrantes_Y_Residuos",
    "rutas_disposicion": [
      "Reutilizacion_Otro_Frente_Proyecto",
      "Devolucion_A_Proveedor",
      "Reciclaje",
      "Disposicion_Adecuada"
    ]
  }
}
```

## UI en F1

- **Dashboard:** pipeline interactivo de 7 etapas + bloque logística inversa (placeholders F2).
- **Menú:** agrupado por fase de la cadena (1 Proveedores, 2 Compras, 4 Almacén, 7 Cliente) + Catálogos + Administración.
- **Usuarios y roles:** CRUD con Spatie (`admin.users`); asignación de roles seedados (sin editor de permisos sueltos).

## Roles Spatie (seed)

Admin, direccion_general, ventas, produccion, compras, contabilidad, almacen, logistica, laboratorio(+_aux), calidad, rh, recepcion, mantenimiento.
