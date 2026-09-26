<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrdenCompra extends Model
{
    use HasFactory;

    protected $table = 'ordenes_compras';

    protected $primaryKey = 'id_orden_compra';

    protected $fillable = [
        'id_requisicion',
        'id_cotizacion',
        'tipo_oc',
        'fecha',
        'id_proveedor',
        'subtotal',
        'id_iva',
        'iva',
        'total',
        'monto_pagado',
        'estado_pago',
        'tipo_pago',
        'tiempo_entrega',
        'descuento',
        'iva_retenido',
        'id_departamento',
        'id_cc',
        'id_proyecto',
        'observacion',
        'autorizacion',
        'id_usuario',
        'flete',
        'lugar_entrega',
        'garantia',
        'status',
        'vobo',
        'solicita',
        'check_flete',
        'enviar_compra',
        'registrado',
        'modificado',
        'id_moneda',
        'id_usuario_solicita',
        'id_usuario_general',
        'firma_autoriza',
        'firma_solicita',
        'firma_general',
        'anio',
        'contador',
        'id_documento',
    ];

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor', 'id_proveedor');
    }

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'id_departamento', 'id_departamento');
    }

    public function ivaRel(): BelongsTo
    {
        return $this->belongsTo(Iva::class, 'id_iva', 'id_iva');
    }

    public function moneda(): BelongsTo
    {
        return $this->belongsTo(Moneda::class, 'id_moneda', 'id_moneda');
    }

    public function centroCosto(): BelongsTo
    {
        return $this->belongsTo(CentroCosto::class, 'id_cc', 'id_cc');
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    public function cotizacion(): BelongsTo
    {
        return $this->belongsTo(Cotizacion::class, 'id_cotizacion', 'id_cotizacion');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(OrdenCompraPago::class, 'id_orden_compra', 'id_orden_compra');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function requisicion(): BelongsTo
    {
        return $this->belongsTo(Requisicion::class, 'id_requisicion', 'id_requisicion');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleOrdenCompra::class, 'id_orden_compra', 'id_orden_compra');
    }

    public function isLockedByFirmas(): bool
    {
        return filled($this->firma_autoriza) || filled($this->firma_general);
    }
}
