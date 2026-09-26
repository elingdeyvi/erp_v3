<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdenCompraPago extends Model
{
    use HasFactory;

    protected $table = 'orden_compra_pagos';

    protected $primaryKey = 'id_pago';

    protected $fillable = [
        'id_orden_compra',
        'fecha',
        'monto',
        'forma_pago',
        'referencia',
        'status',
        'id_usuario',
        'observacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'monto' => 'decimal:2',
            'status' => 'integer',
        ];
    }

    public function ordenCompra(): BelongsTo
    {
        return $this->belongsTo(OrdenCompra::class, 'id_orden_compra', 'id_orden_compra');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }
}
