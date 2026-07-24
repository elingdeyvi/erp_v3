# REGLAS DE NEGOCIO IDENTIFICADAS
## Módulos Críticos - Sistema ERP v2

Este documento detalla las reglas de negocio específicas encontradas en el código para cada módulo crítico.

---

## 1. ORDENES DE COMPRA (OrdenesComprasController)

### 1.1. Estados y Campos Relevantes

| Campo | Valores | Significado |
|-------|---------|------------|
| `status` | `0` = Cancelada<br>`1` = Activa | Estado de la orden |
| `firma_autoriza` | `null` o `archivo.png` | Firma de autorización (compras) |
| `firma_solicita` | `null` o `archivo.png` | Firma de solicitud (departamento) |
| `firma_general` | `null` o `archivo.png` | Firma de gerente/contabilidad |
| `enviar_compra` | `'NO'` o `'SI'` | Si ya fue enviada a compras |

### 1.2. Reglas de Negocio para EDICIÓN

✅ **Regla 1: Estado Cancelado**
- **Condición:** `status == 0`
- **Acción:** NO PERMITIR edición
- **Razón:** Orden ya cancelada, no debe modificarse

✅ **Regla 2: Firma de Autorización**
- **Condición:** `!empty($model->firma_autoriza)`
- **Acción:** NO PERMITIR edición
- **Razón:** Ya tiene firma de autorización, proceso avanzado

✅ **Regla 3: Firma General (Gerente)**
- **Condición:** `!empty($model->firma_general)`
- **Acción:** NO PERMITIR edición
- **Razón:** Ya tiene firma de gerente, proceso finalizado

✅ **Regla 4: Roles Permitidos**
- **Roles:** `compras`, `contabilidad`, `direccion_general`
- **Acción:** Solo estos roles pueden editar
- **Razón:** Control de acceso por departamento

✅ **Regla 5: Restricción por Departamento**
- **Condición:** Usuario NO es `compras` ni `contabilidad` ni `direccion_general`
- **Validación:** `$model->id_departamento == $usuario->id_departamento`
- **Acción:** Solo puede editar órdenes de su departamento
- **Razón:** Aislamiento de datos por departamento

### 1.3. Reglas de Negocio para ELIMINACIÓN

✅ **Regla 1: Firmas Presentes**
- **Condición:** `!empty($model->firma_autoriza) || !empty($model->firma_general)`
- **Acción:** NO PERMITIR eliminación
- **Razón:** Ya tiene firmas, proceso avanzado

✅ **Regla 2: Roles Permitidos**
- **Roles:** `compras`, `contabilidad`, `direccion_general`
- **Acción:** Solo estos roles pueden eliminar

✅ **Regla 3: Restricción por Departamento**
- **Condición:** Usuario NO es `compras` ni `contabilidad` ni `direccion_general`
- **Validación:** `$model->id_departamento == $usuario->id_departamento`
- **Acción:** Solo puede eliminar órdenes de su departamento

✅ **Regla 4: Lógica de Negocio Preservada**
- **Nota:** El código existente actualiza `cantidad_procesada` en `DetallesRequisiciones`
- **Acción:** Esta lógica se mantiene INTACTA
- **Método:** `actionDelete()` líneas 709-759

---

## 2. REQUISICIONES (RequisicionesController)

### 2.1. Estados y Campos Relevantes

| Campo | Valores | Significado |
|-------|---------|------------|
| `status` | `0` = Cancelada<br>`1` = Activa<br>`2` = En proceso | Estado de la requisición |
| `enviar_compra` | `'NO'` o `'SI'` | Si ya fue enviada a compras |
| `autoriza_produccion` | `'NO'` o `'SI'` | Si ya fue autorizada por producción |
| `enterado_compra` | `'NO'` o `'SI'` | Si compras ya está enterada |
| `entregada_compra` | `'NO'` o `'SI'` | Si ya fue entregada |
| `firma_solicita` | `null` o `archivo.png` | Firma de solicitud |

### 2.2. Reglas de Negocio para EDICIÓN

✅ **Regla 1: Estado Cancelado**
- **Condición:** `status == 0`
- **Acción:** NO PERMITIR edición
- **Razón:** Requisición cancelada

✅ **Regla 2: Ya Enviada a Compras**
- **Condición:** `enviar_compra == 'SI'`
- **Acción:** NO PERMITIR edición
- **Razón:** Ya está en proceso de compras, no debe modificarse

✅ **Regla 3: Ya Autorizada por Producción**
- **Condición:** `autoriza_produccion == 'SI'`
- **Acción:** NO PERMITIR edición
- **Razón:** Ya autorizada, proceso avanzado

✅ **Regla 4: Roles y Departamento**
- **Roles Permitidos:** 
  - `compras` (puede editar todas)
  - Departamento solicitante (solo las suyas)
- **Validación:** 
  - Si es `compras`: ✅ Permitir
  - Si NO es `compras`: Validar `$model->id_departamento == $usuario->id_departamento`
- **Razón:** Control de acceso por departamento

### 2.3. Reglas de Negocio para ELIMINACIÓN

✅ **Regla 1: Ya Enviada a Compras**
- **Condición:** `enviar_compra == 'SI'`
- **Acción:** NO PERMITIR eliminación
- **Razón:** Ya está en proceso de compras

✅ **Regla 2: Ordenes de Compra Asociadas**
- **Condición:** Tiene `ordenesComprasRequisiciones` con `status != 0`
- **Acción:** NO PERMITIR eliminación
- **Razón:** Ya tiene ordenes de compra activas asociadas
- **Validación:** 
  ```php
  foreach ($model->ordenesComprasRequisiciones as $ocReq) {
      if ($ocReq->ordenCompra->status != 0) {
          return false; // No permitir
      }
  }
  ```

✅ **Regla 3: Roles y Departamento**
- **Roles Permitidos:** 
  - `compras` (puede eliminar todas)
  - Departamento solicitante (solo las suyas)
- **Validación:** Igual que edición

---

## 3. REQUERIMIENTOS (VentasController)

### 3.1. Estados y Campos Relevantes

| Campo | Valores | Significado |
|-------|---------|------------|
| Relación con `detallesVentas` | Array | Productos del requerimiento |
| Relación con `requisicionesVentas` | Array | Requisiciones asociadas |
| Relación con `remisiones` | Array | Remisiones generadas |
| Relación con `facturacion` | Objeto | Facturación asociada |

### 3.2. Reglas de Negocio para EDICIÓN

✅ **Regla 1: Roles Permitidos**
- **Roles:** `ventas`, `direccion_general`
- **Acción:** Solo estos roles pueden editar
- **Razón:** Control de acceso

✅ **Regla 2: Estado Finalizado**
- **Nota:** Revisar campo de estado en modelo `Ventas`
- **Acción:** No editar si está finalizado o entregado
- **Razón:** Requerimiento completado

✅ **Regla 3: Remisiones Activas**
- **Condición:** Tiene `remisiones` con `finalizado != 'SI'`
- **Acción:** NO PERMITIR edición (o validar según regla de negocio)
- **Razón:** Ya tiene remisiones en proceso

### 3.3. Reglas de Negocio para ELIMINACIÓN

✅ **Regla 1: Roles Permitidos**
- **Roles:** `ventas`, `direccion_general`

✅ **Regla 2: Relaciones Activas**
- **Validar:**
  - `detallesVentas` (productos)
  - `requisicionesVentas` (requisiciones asociadas)
  - `remisiones` (remisiones generadas)
  - `facturacion` (facturación)
- **Acción:** NO PERMITIR eliminación si tiene relaciones activas
- **Razón:** Integridad referencial

✅ **Regla 3: Lógica de Negocio Preservada**
- **Nota:** El código existente elimina `detallesVentas` antes de eliminar
- **Método:** `actionDelete()` líneas 373-377
- **Acción:** Esta lógica se mantiene INTACTA

---

## 4. CUENTAS POR COBRAR (CuentasPorCombrarController)

### 4.1. Estados y Campos Relevantes

| Campo | Valores | Significado |
|-------|---------|------------|
| `status` | `0` = Cancelada/Inactiva<br>`1` = Activa<br>`5` = Pagada | Estado de la cuenta |
| Relación con `facturacion` | Objeto | Facturación asociada |
| Relación con `venta` | Objeto | Venta asociada |

### 4.2. Reglas de Negocio para EDICIÓN

✅ **Regla 1: Roles Permitidos**
- **Roles:** `contabilidad`, `direccion_general`
- **Acción:** Solo estos roles pueden editar
- **Razón:** Control de acceso financiero

✅ **Regla 2: Estado Pagada**
- **Condición:** `status == 5`
- **Acción:** NO PERMITIR edición
- **Razón:** Cuenta ya pagada, no debe modificarse

✅ **Regla 3: Estado Cancelada**
- **Condición:** `status == 0`
- **Acción:** NO PERMITIR edición (o validar según regla)
- **Razón:** Cuenta cancelada

### 4.3. Reglas de Negocio para ELIMINACIÓN

✅ **Regla 1: Roles Permitidos**
- **Roles:** `contabilidad`, `direccion_general`

✅ **Regla 2: Estado Pagada**
- **Condición:** `status == 5`
- **Acción:** NO PERMITIR eliminación
- **Razón:** Cuenta pagada, debe mantenerse para auditoría

✅ **Regla 3: Eliminación Lógica (No Física)**
- **Acción:** NO eliminar físicamente, solo desactivar
- **Método:** `status = 0` (línea 348)
- **Razón:** Preservar historial para auditoría
- **Nota:** Esta lógica ya está implementada, solo validar antes de ejecutar

---

## 5. REMISIONES (RemisionesController)

### 5.1. Estados y Campos Relevantes

| Campo | Valores | Significado |
|-------|---------|------------|
| `finalizado` | `'NO'` o `'SI'` | Si la remisión está finalizada |
| `entregado` | `'NO'` o `'SI'` | Si ya fue entregada |
| `validado` | `'NO'` o `'SI'` | Si ya fue validada |
| Relación con `venta` | Objeto | Venta asociada |

### 5.2. Reglas de Negocio para EDICIÓN

✅ **Regla 1: Roles Permitidos**
- **Roles:** `logistica` (según vista `_columns.php` línea 167)
- **Acción:** Solo este rol puede editar

✅ **Regla 2: Estado Finalizado**
- **Condición:** `finalizado == 'SI'`
- **Acción:** NO PERMITIR edición
- **Razón:** Remisión finalizada

### 5.3. Reglas de Negocio para ELIMINACIÓN

✅ **Regla 1: Roles Permitidos**
- **Roles:** `logistica` (según vista `_columns.php` línea 148)

✅ **Regla 2: Estado Finalizado**
- **Condición:** `finalizado == 'SI'`
- **Acción:** NO PERMITIR eliminación
- **Razón:** Remisión finalizada

✅ **Regla 3: Eliminación Lógica**
- **Nota:** Revisar si usa `at_fkestado = 2` o `status = 0`
- **Acción:** Validar antes de ejecutar eliminación lógica

---

## 6. MÓDULOS CON ACCESO LIBRE

Estos módulos actualmente **NO tienen validación de roles** en los controladores:

### 6.1. Lista de Módulos

1. **ClientesController** - Gestión de clientes
2. **ProductosController** - Gestión de productos
3. **ProveedoresController** - Gestión de proveedores
4. **DepartamentosController** - Gestión de departamentos
5. **CentroCostosController** - Gestión de centros de costo
6. **UnidadesController** - Gestión de unidades
7. **IvasController** - Gestión de IVAs
8. **MonedasController** - Gestión de monedas

### 6.2. Recomendación de Validación

✅ **Validación Básica Recomendada:**
- **Roles Permitidos:** `Admin`, `direccion_general`
- **Razón:** Son módulos de configuración/catálogo
- **Acción:** Implementar validación básica de roles administrativos

### 6.3. Excepciones Especiales

#### DepartamentosController
- **Nota:** Ya tiene método `validaAntesDeEliminar()` (línea 247)
- **Validación:** Verifica relaciones antes de eliminar
- **Acción:** Solo agregar validación de roles

#### CentroCostosController
- **Nota:** Ya tiene método `validaAntesDeEliminar()` (línea 247)
- **Validación:** Verifica relaciones antes de eliminar
- **Acción:** Solo agregar validación de roles

---

## 7. RESUMEN DE VALIDACIONES POR MÓDULO

| Módulo | Validar Status | Validar Firmas | Validar Roles | Validar Departamento | Validar Relaciones |
|--------|---------------|----------------|--------------|---------------------|-------------------|
| **Ordenes de Compra** | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Requisiciones** | ✅ | ❌ | ✅ | ✅ | ✅ |
| **Requerimientos (Ventas)** | ✅ | ❌ | ✅ | ❌ | ✅ |
| **Cuentas por Cobrar** | ✅ | ❌ | ✅ | ❌ | ✅ |
| **Remisiones** | ✅ | ❌ | ✅ | ❌ | ⚠️ |
| **Módulos Libres** | ❌ | ❌ | ✅ | ❌ | ⚠️ |

---

## 8. NOTAS IMPORTANTES

### 8.1. Preservación de Lógica de Negocio

✅ **CRÍTICO:** Todas las validaciones se agregan **ANTES** del código existente.  
✅ **CRÍTICO:** La lógica de negocio existente (transacciones, cálculos, actualizaciones) se mantiene **INTACTA**.  
✅ **CRÍTICO:** Solo se agregan validaciones de seguridad, NO se modifica el flujo de negocio.

### 8.2. Compatibilidad

✅ Las validaciones retornan respuestas JSON apropiadas para peticiones AJAX.  
✅ Los mensajes de error son claros y específicos.  
✅ No se requiere modificar vistas o frontend.

### 8.3. Rendimiento

✅ Las validaciones son eficientes (consultas optimizadas).  
✅ No se agregan consultas innecesarias.  
✅ Impacto mínimo en tiempo de respuesta.

---

**Documento generado:** [Fecha]  
**Versión:** 1.0  
**Estado:** Para Implementación
