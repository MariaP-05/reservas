<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empleado extends Model
{
    protected $fillable = [
        'nombre',
        'telefono',
        'mail',
    ];

    public function sueldos(): HasMany
    {
        return $this->hasMany(Sueldo::class, 'id_empleado')->orderBy('fecha_desde');
    }
}
