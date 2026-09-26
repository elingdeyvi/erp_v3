<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyectos';

    protected $primaryKey = 'id_proyecto';

    protected $fillable = [
        'nombre',
        'clave',
        'id_cliente',
        'id_cc',
        'fecha_inicio',
        'fecha_fin',
        'avance_pct',
        'ubicacion',
        'descripcion',
        'status',
        'id_usuario',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'avance_pct' => 'decimal:2',
            'status' => 'integer',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function centroCosto(): BelongsTo
    {
        return $this->belongsTo(CentroCosto::class, 'id_cc', 'id_cc');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function requisiciones(): HasMany
    {
        return $this->hasMany(Requisicion::class, 'id_proyecto', 'id_proyecto');
    }

    public function ordenesCompras(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'id_proyecto', 'id_proyecto');
    }

    public function cotizaciones(): HasMany
    {
        return $this->hasMany(Cotizacion::class, 'id_proyecto', 'id_proyecto');
    }
}
