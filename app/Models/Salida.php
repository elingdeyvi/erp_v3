<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Salida extends Model
{
    use HasFactory;

    protected $table = 'salidas';

    protected $primaryKey = 'id_salida';

    protected $fillable = [
        'fecha',
        'envia',
        'transporta',
        'recibe',
        'id_usuario',
        'observacion',
        'status',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleSalida::class, 'id_salida', 'id_salida');
    }
}
