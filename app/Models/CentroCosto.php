<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CentroCosto extends Model
{
    use HasFactory;

    protected $table = 'centro_costos';

    protected $primaryKey = 'id_cc';

    protected $fillable = [
        'centro_costo',
        'status',
        'descripcion',
        'clave',
    ];
}
