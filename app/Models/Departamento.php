<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departamento extends Model
{
    use HasFactory;

    protected $table = 'departamentos';

    protected $primaryKey = 'id_departamento';

    protected $fillable = [
        'departamento',
        'jefe_departamento',
        'status',
        'departamento_general',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'departamento_id', 'id_departamento');
    }

    public function requisiciones(): HasMany
    {
        return $this->hasMany(Requisicion::class, 'id_departamento', 'id_departamento');
    }

    public function ordenesCompras(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'id_departamento', 'id_departamento');
    }
}
