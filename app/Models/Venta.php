<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';

    protected $fillable = [
        'fecha',
        'descripcion',
        'status',
        'id_cliente',
        'id_proyecto',
        'observaciones',
        'autoriza',
        'oc',
        'folio',
        'enviar_produccion',
        'enterado_produccion',
        'enviar_contabilidad',
        'terminado_logistica',
        'finalizado',
        'registrado',
        'modificado',
        'id_user_creador',
        'id_user_modificador',
        'firma_elaboro',
        'almacen_acceso',
        'enviar_almacen',
        'validar_almacen',
        'muestra_entregada',
        'enviar_laboratorio',
        'recebido_laboratorio',
        'es_direccion_venta_cliente',
        'regresado_por_errores',
        'enviar_logistica',
        'recebido_logistica',
        'incia_contabilidad',
        'termina_contabilidad',
        'inicia_logistica',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'id_venta');
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user_creador');
    }

    public function isWorkflowAdvanced(): bool
    {
        return $this->finalizado === 'SI'
            || $this->enviar_produccion === 'SI'
            || $this->enviar_almacen === 'SI'
            || $this->enviar_laboratorio === 'SI'
            || $this->enviar_logistica === 'SI'
            || $this->enviar_contabilidad === 'SI';
    }
}
