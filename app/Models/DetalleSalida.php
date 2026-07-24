<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleSalida extends Model
{
    use HasFactory;

    protected $table = 'detalles_salidas';

    protected $primaryKey = 'id_detalle_sal';

    protected $fillable = [
        'id_salida',
        'id_producto',
        'cantidad',
    ];

    public function salida(): BelongsTo
    {
        return $this->belongsTo(Salida::class, 'id_salida', 'id_salida');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }
}
