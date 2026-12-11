<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $fillable = ['activo', 'fecha_apertura', 'fecha_cierre'];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'fecha_apertura' => 'datetime',
            'fecha_cierre' => 'datetime',
        ];
    }
}
