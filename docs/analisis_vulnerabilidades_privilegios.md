# Análisis de Vulnerabilidades de Privilegios y Lógica de Negocio

## Resumen Ejecutivo

Este documento identifica vulnerabilidades críticas donde los roles del sistema pueden estar saltándose la lógica de negocio y realizando operaciones no autorizadas, específicamente en los módulos de **Ordenes de Compra** y **Requisiciones**.

---

## 1. ROLES Y PRIVILEGIOS IDENTIFICADOS

### 1.1. Rol "compras"
**Ubicación:** `components/Utilidades.php` línea 358-360

```php
public static function rol_compras(){
    return Yii::$app->user->identity->hasRole('compras',false);
}
```

**Privilegios según documentación:**
- Puede editar órdenes de compra (debería validar estado y firmas)
- Puede editar requisiciones (debería validar estado y flujo)
- Puede ver todos los departamentos
- Puede autorizar requisiciones

### 1.2. Rol "contabilidad"
**Ubicación:** `components/Utilidades.php` línea 349-351

```php
public static function rol_contabilidad(){
    return Yii::$app->user->identity->hasRole('contabilidad',false);
}
```

**Privilegios según documentación:**
- Puede editar órdenes de compra (debería validar estado y firmas)
- Puede ver todos los departamentos
- Puede firmar órdenes de compra

### 1.3. Rol Combinado "contabilidad_compras"
**Ubicación:** `components/Utilidades.php` línea 352-354

```php
public static function rol_contabilidad_compras(){
    return Yii::$app->user->identity->hasRole('contabilidad',false) || 
           Yii::$app->user->identity->hasRole('compras',false) || 
           Yii::$app->user->identity->hasRole('direccion_general',false);
}
```

---

## 2. VULNERABILIDADES CRÍTICAS ENCONTRADAS

### ⚠️ VULNERABILIDAD #1: OrdenesComprasController::actionUpdate() - Sin Validaciones

**Ubicación:** `controllers/OrdenesComprasController.php` línea 407-677

**Problema:**
El método `actionUpdate()` NO valida:
- ❌ Si el usuario tiene el rol correcto (compras, contabilidad, direccion_general)
- ❌ Si la orden está cancelada (`status=0`)
- ❌ Si tiene firmas de autorización (`firma_autoriza` o `firma_general`)
- ❌ Si el usuario puede editar ese departamento
- ❌ Si `enviar_compra='SI'` (ya procesada)

**Código Vulnerable:**
```php
public function actionUpdate($id)
{
    $request = Yii::$app->request;
    $model   = $this->findModel($id);  // ❌ No valida permisos
    
    // ... código continúa sin validaciones ...
    
    if($model->load($request->post()) && isset($request->post()['DestallesOrdenesCompras'])){
        // ❌ Permite guardar sin verificar estado, firmas, roles, etc.
        if($model->save(false)){
            // ... guarda cambios ...
        }
    }
}
```

**Impacto:**
- Un usuario con rol "compras" puede editar órdenes de compra:
  - ✅ Ya canceladas (`status=0`)
  - ✅ Ya autorizadas (con `firma_autoriza` o `firma_general`)
  - ✅ De otros departamentos sin permiso
  - ✅ Ya procesadas (`enviar_compra='SI'`)

**Reglas de Negocio que se Saltan:**
1. No se debe editar si `status=0` (cancelada)
2. No se debe editar si tiene `firma_autoriza` (ya autorizada)
3. No se debe editar si tiene `firma_general` (firma de gerente)
4. Solo compras/contabilidad/direccion_general pueden editar
5. Usuarios no-compras solo pueden editar su departamento

---

### ⚠️ VULNERABILIDAD #2: OrdenesComprasController::actionDelete() - Sin Validaciones

**Ubicación:** `controllers/OrdenesComprasController.php` línea 709-759

**Problema:**
El método `actionDelete()` NO valida:
- ❌ Si el usuario tiene el rol correcto
- ❌ Si la orden tiene firmas (no se debe eliminar)
- ❌ Si tiene relaciones activas (requisiciones asociadas)
- ❌ Si el usuario puede eliminar ese departamento

**Código Vulnerable:**
```php
public function actionDelete($id)
{
    $request = Yii::$app->request;
    $model   = $this->findModel($id);  // ❌ No valida permisos
    
    // ... actualiza cantidad_procesada ...
    
    $model->status = 0;  // ❌ Cancela sin validar si tiene firmas
    $model->save(false);
}
```

**Impacto:**
- Un usuario puede "eliminar" (cancelar) órdenes de compra:
  - ✅ Ya autorizadas (con firmas)
  - ✅ Con requisiciones procesadas
  - ✅ De otros departamentos

---

### ⚠️ VULNERABILIDAD #3: RequisicionesController::actionUpdate() - Sin Validaciones

**Ubicación:** `controllers/RequisicionesController.php` línea 369-478

**Problema:**
El método `actionUpdate()` NO valida:
- ❌ Si el usuario tiene el rol correcto (compras o departamento solicitante)
- ❌ Si la requisición está cancelada (`status=0`)
- ❌ Si ya fue enviada a compras (`enviar_compra='SI'`)
- ❌ Si ya fue autorizada (`autoriza_produccion='SI'`)
- ❌ Si el usuario puede editar ese departamento
- ❌ Si tiene órdenes de compra asociadas activas

**Código Vulnerable:**
```php
public function actionUpdate($id)
{
    Yii::$app->response->format = Response::FORMAT_JSON;
    $request = Yii::$app->request;
    $model   = $this->findModel($id);  // ❌ No valida permisos
    
    // ... código continúa sin validaciones ...
    
    if($model->load($request->post()) && $model->validate() && isset($request->post()['DetallesRequisiciones'])){
        // ❌ Permite guardar sin verificar estado, flujo, roles, etc.
        if($model->save(false)){
            // ... guarda cambios ...
        }
    }
}
```

**Impacto:**
- Un usuario puede editar requisiciones:
  - ✅ Ya canceladas (`status=0` o `status=3` o `status=4`)
  - ✅ Ya enviadas a compras (`enviar_compra='SI'`)
  - ✅ Ya autorizadas (`autoriza_produccion='SI'`)
  - ✅ Con órdenes de compra asociadas
  - ✅ De otros departamentos (si no es compras)

**Reglas de Negocio que se Saltan:**
1. No se debe editar si `status=0,3,4` (cancelada/finalizada)
2. No se debe editar si `enviar_compra='SI'` (ya enviada)
3. No se debe editar si `autoriza_produccion='SI'` (ya autorizada)
4. Solo departamento solicitante o compras pueden editar
5. Compras puede editar todas, otros solo las suyas

---

### ⚠️ VULNERABILIDAD #4: RequisicionesController::actionDelete() - Sin Validaciones

**Ubicación:** `controllers/RequisicionesController.php` línea 510-533

**Problema:**
El método `actionDelete()` NO valida:
- ❌ Si el usuario tiene el rol correcto
- ❌ Si tiene órdenes de compra asociadas activas
- ❌ Si tiene relaciones activas
- ❌ Si el usuario puede eliminar ese departamento

**Código Vulnerable:**
```php
public function actionDelete($id)
{
    $request = Yii::$app->request;
    $model   = $this->findModel($id);  // ❌ No valida permisos
    
    $model->status=4;  // ❌ Cambia status sin validar relaciones
    $model->save(false);
}
```

**Impacto:**
- Un usuario puede "eliminar" requisiciones:
  - ✅ Con órdenes de compra asociadas activas
  - ✅ Ya procesadas
  - ✅ De otros departamentos

---

## 3. VALIDACIONES QUE DEBERÍAN EXISTIR (Según Documentación)

### 3.1. Para OrdenesComprasController::actionUpdate()

**Según:** `documentacion/ejemplos_implementacion_seguridad.md` líneas 159-196

```php
public function actionUpdate($id)
{
    $request = Yii::$app->request;
    $model   = $this->findModel($id);
    
    // ✅ VALIDACIÓN DE SEGURIDAD - FALTA IMPLEMENTAR
    if (!BusinessRulesValidator::canEditOrdenCompra($model, Yii::$app->user->identity)) {
        throw new ForbiddenHttpException('No tiene permiso para editar esta orden de compra.');
    }
    
    // Validaciones que deberían existir:
    // 1. status != 0 (no cancelada)
    // 2. firma_autoriza vacía (no autorizada)
    // 3. firma_general vacía (no firmada por gerente)
    // 4. Rol: compras, contabilidad o direccion_general
    // 5. Si no es compras/contabilidad, solo su departamento
    // 6. enviar_compra != 'SI' (opcional, según reglas)
}
```

### 3.2. Para RequisicionesController::actionUpdate()

**Según:** `documentacion/cotizacion_seguridad_edicion_eliminacion.md` líneas 242-295

```php
public function actionUpdate($id)
{
    $request = Yii::$app->request;
    $model   = $this->findModel($id);
    
    // ✅ VALIDACIÓN DE SEGURIDAD - FALTA IMPLEMENTAR
    if (!BusinessRulesValidator::canEditRequisicion($model, Yii::$app->user->identity)) {
        throw new ForbiddenHttpException('No tiene permiso para editar esta requisición.');
    }
    
    // Validaciones que deberían existir:
    // 1. status != 0,3,4 (no cancelada/finalizada)
    // 2. enviar_compra != 'SI' (no enviada)
    // 3. autoriza_produccion != 'SI' (no autorizada)
    // 4. Rol: departamento solicitante o compras
    // 5. Si no es compras, solo su departamento
    // 6. No tener ordenes de compra activas asociadas
}
```

---

## 4. OTROS CONTROLADORES CON POSIBLES VULNERABILIDADES

Los siguientes controladores también tienen métodos `actionUpdate()` y `actionDelete()` que deberían revisarse:

1. **VentasController** - `actionUpdate()`, `actionDelete()`
2. **FacturacionController** - `actionUpdate()`, `actionDelete()`
3. **CuentasPorCombrarController** - `actionUpdate()`, `actionDelete()`
4. **OrdenesComprasVentasController** - `actionUpdate()`, `actionDelete()`
5. **SolicitudesAlmacenController** - `actionUpdate()`, `actionDelete()`
6. **SolicitudesLogisticaController** - `actionUpdate()`, `actionDelete()`
7. **RemisionesController** - `actionUpdate()`, `actionDelete()`

**Nota:** Estos no fueron analizados en detalle, pero deberían revisarse siguiendo el mismo patrón.

---

## 5. RECOMENDACIONES

### 5.1. Implementación Inmediata

1. **Agregar validaciones en OrdenesComprasController::actionUpdate()**
   - Validar roles antes de permitir edición
   - Validar estado (status != 0)
   - Validar firmas (firma_autoriza y firma_general vacías)
   - Validar departamento

2. **Agregar validaciones en OrdenesComprasController::actionDelete()**
   - Validar roles
   - Validar que no tenga firmas
   - Validar relaciones activas

3. **Agregar validaciones en RequisicionesController::actionUpdate()**
   - Validar roles y departamento
   - Validar estado (status != 0,3,4)
   - Validar flujo (enviar_compra, autoriza_produccion)
   - Validar relaciones activas

4. **Agregar validaciones en RequisicionesController::actionDelete()**
   - Validar roles
   - Validar relaciones activas (órdenes de compra)

### 5.2. Crear Clase de Validación Centralizada

Crear `components/BusinessRulesValidator.php` con métodos estáticos:
- `canEditOrdenCompra($model, $user)`
- `canDeleteOrdenCompra($model, $user)`
- `canEditRequisicion($model, $user)`
- `canDeleteRequisicion($model, $user)`

### 5.3. Implementar Trait de Seguridad

Crear `components/SecurityValidationTrait.php` con métodos:
- `validateEditPermission($model, $requiredRoles, $customValidator)`
- `validateDeletePermission($model, $requiredRoles, $customValidator)`

### 5.4. Auditoría y Logging

Agregar logging de todas las operaciones de edición/eliminación para detectar intentos no autorizados:
- Usuario que intentó la operación
- Rol del usuario
- Estado del registro
- Si fue permitido o denegado

---

## 6. EJEMPLOS DE EXPLOTACIÓN

### Escenario 1: Usuario "compras" edita orden ya autorizada

```php
// Usuario con rol "compras" puede hacer:
POST /ordenes-compras/update?id=123
{
    "OrdenesCompras": {
        "total": 999999,  // Cambiar total
        "id_proveedor": 999  // Cambiar proveedor
    }
}
// ❌ Se guarda aunque tenga firma_autoriza y firma_general
```

### Escenario 2: Usuario edita requisición ya procesada

```php
// Usuario puede hacer:
POST /requisiciones/update?id=456
{
    "Requisiciones": {
        "cantidad": 999999  // Cambiar cantidad
    }
}
// ❌ Se guarda aunque enviar_compra='SI' y tenga orden de compra asociada
```

### Escenario 3: Usuario elimina orden con firmas

```php
// Usuario puede hacer:
POST /ordenes-compras/delete?id=123
// ❌ Se cancela aunque tenga firma_autoriza y firma_general
```

---

## 7. CONCLUSIÓN

**Estado Actual:** ❌ **CRÍTICO**

Los controladores principales (`OrdenesComprasController` y `RequisicionesController`) **NO implementan las validaciones de seguridad** documentadas en `documentacion/ejemplos_implementacion_seguridad.md` y `documentacion/cotizacion_seguridad_edicion_eliminacion.md`.

**Riesgo:**
- 🔴 **ALTO**: Usuarios pueden modificar/eliminar registros que deberían estar protegidos
- 🔴 **ALTO**: Se pueden saltar flujos de aprobación (firmas)
- 🔴 **ALTO**: Se pueden modificar datos financieros críticos sin autorización
- 🔴 **ALTO**: Violación de integridad de datos y auditoría

**Prioridad:** 🔥 **URGENTE** - Implementar validaciones inmediatamente

---

## 8. REFERENCIAS

- `components/Utilidades.php` - Definición de roles
- `controllers/OrdenesComprasController.php` - Controlador vulnerable
- `controllers/RequisicionesController.php` - Controlador vulnerable
- `documentacion/ejemplos_implementacion_seguridad.md` - Documentación de validaciones esperadas
- `documentacion/cotizacion_seguridad_edicion_eliminacion.md` - Reglas de negocio
- `documentacion/reglas_negocio_modulos_criticos.md` - Reglas adicionales

---

**Fecha de Análisis:** 2024
**Analista:** Sistema de Análisis Automatizado
**Versión del Documento:** 1.0
