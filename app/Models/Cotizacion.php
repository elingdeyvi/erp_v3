<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cotizacion extends Model
{
    use HasFactory;

    protected $table = 'cotizaciones';

    protected $primaryKey = 'id_cotizacion';

    protected $fillable = [
        'id_requisicion',
        'id_proyecto',
        'id_proveedor',
        'fecha',
        'vigencia',
        'subtotal',
        'id_iva',
        'iva',
        'total',
        'id_moneda',
        'status',
        'id_usuario',
        'observacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'vigencia' => 'date',
            'subtotal' => 'decimal:2',
            'iva' => 'decimal:2',
            'total' => 'decimal:2',
            'status' => 'integer',
        ];
    }

    public const STATUS_BORRADOR = 1;

    public const STATUS_ENVIADA = 2;

    public const STATUS_SELECCIONADA = 3;

    public const STATUS_DESCARTADA = 0;

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor', 'id_proveedor');
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    public function requisicion(): BelongsTo
    {
        return $this->belongsTo(Requisicion::class, 'id_requisicion', 'id_requisicion');
    }

    public function ivaRel(): BelongsTo
    {
        return $this->belongsTo(Iva::class, 'id_iva', 'id_iva');
    }

    public function moneda(): BelongsTo
    {
        return $this->belongsTo(Moneda::class, 'id_moneda', 'id_moneda');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(CotizacionDetalle::class, 'id_cotizacion', 'id_cotizacion');
    }

    public function statusLabel(): string
    {
        return match ((int) $this->status) {
            self::STATUS_SELECCIONADA => 'Seleccionada',
            self::STATUS_ENVIADA => 'Enviada',
            self::STATUS_DESCARTADA => 'Descartada',
            default => 'Borrador',
        };
    }
}
