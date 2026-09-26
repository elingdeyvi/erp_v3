<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Entrada extends Model
{
    use HasFactory;

    protected $table = 'entradas';

    protected $primaryKey = 'id_entrada';

    protected $fillable = [
        'fecha',
        'orden_compra',
        'id_orden_compra',
        'tipo_documento',
        'folio_doc',
        'id_moneda',
        'id_usuario',
        'id_proyecto',
        'observaciones',
        'recibe',
        'transporta',
        'envia',
        'status',
        'validada_vs_oc',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function moneda(): BelongsTo
    {
        return $this->belongsTo(Moneda::class, 'id_moneda', 'id_moneda');
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    public function ordenCompra(): BelongsTo
    {
        return $this->belongsTo(OrdenCompra::class, 'id_orden_compra', 'id_orden_compra');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleEntrada::class, 'id_entrada', 'id_entrada');
    }
}
