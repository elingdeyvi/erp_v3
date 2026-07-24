<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unidad extends Model
{
    use HasFactory;

    protected $table = 'unidades';

    protected $primaryKey = 'id_unidad';

    protected $fillable = [
        'unidad',
        'status',
    ];

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'id_unidad', 'id_unidad');
    }
}
