<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Requisicion extends Model
{
    use HasFactory;

    protected $table = 'requisiciones';

    protected $primaryKey = 'id_requisicion';

    protected $fillable = [
        'fecha',
        'id_cc',
        'id_proyecto',
        'id_departamento',
        'comentarios',
        'urgencia',
        'autorizacion',
        'id_usuario',
        'status',
        'vobo',
        'autoriza',
        'id_usuario_responde',
        'enviar_produccion',
        'autoriza_produccion',
        'observacion',
        'registrado',
        'modificado',
        'enviar_compra',
        'enterado_compra',
        'firma_solicita',
        'firma_responde',
        'comprado',
        'firma_conformidad',
        'fecha_conformidad',
        'anio',
        'contador',
        'id_documento',
    ];

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'id_departamento', 'id_departamento');
    }

    public function centroCosto(): BelongsTo
    {
        return $this->belongsTo(CentroCosto::class, 'id_cc', 'id_cc');
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleRequisicion::class, 'id_requisicion', 'id_requisicion');
    }

    public function ordenesCompras(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'id_requisicion', 'id_requisicion');
    }

    public function hasActiveOrdenesCompra(): bool
    {
        return $this->ordenesCompras()->where('status', '!=', 0)->exists();
    }
}
