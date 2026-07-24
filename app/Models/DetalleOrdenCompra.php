<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleOrdenCompra extends Model
{
    use HasFactory;

    /** Legacy typo table name preserved for fidelity. */
    protected $table = 'destalles_ordenes_compras';

    protected $fillable = [
        'id_orden_compra',
        'id_producto',
        'cantidad',
        'importe',
        'id_unidad',
        'name',
        'autoriza_compra',
        'observacion',
        'precio_unitario',
    ];

    public function ordenCompra(): BelongsTo
    {
        return $this->belongsTo(OrdenCompra::class, 'id_orden_compra', 'id_orden_compra');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }
}
