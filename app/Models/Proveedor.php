<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';

    protected $primaryKey = 'id_proveedor';

    protected $fillable = [
        'razon_social',
        'alias',
        'RFC',
        'id_direccion',
        'tipo_pago',
        'id_moneda',
        'contacto',
        'correo',
        'telefono',
        'id_tipo',
        'status',
        'calle',
        'num_int',
        'num_ext',
        'colonia',
        'municipio',
        'estado',
        'cp',
    ];

    public function moneda(): BelongsTo
    {
        return $this->belongsTo(Moneda::class, 'id_moneda', 'id_moneda');
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'id_proveedor', 'id_proveedor');
    }

    public function ordenesCompras(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'id_proveedor', 'id_proveedor');
    }
}
