<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleRequisicion extends Model
{
    use HasFactory;

    protected $table = 'detalles_requisiciones';

    protected $fillable = [
        'id_requisicion',
        'id_producto',
        'producto',
        'cantidad',
        'id_unidad',
        'autoriza_compra',
        'autoriza_produccion',
        'observacion',
        'cantidad_procesada',
    ];

    public function requisicion(): BelongsTo
    {
        return $this->belongsTo(Requisicion::class, 'id_requisicion', 'id_requisicion');
    }

    public function productoRel(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    public function unidad(): BelongsTo
    {
        return $this->belongsTo(Unidad::class, 'id_unidad', 'id_unidad');
    }
}
