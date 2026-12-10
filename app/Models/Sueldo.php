<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sueldo extends Model
{
    protected $fillable = [
        'monto',
        'fecha_desde',
        'fecha_hasta',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_desde' => 'date:Y-m-d',
        'fecha_hasta' => 'date:Y-m-d',
    ];

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'id_empleado');
    }
}
