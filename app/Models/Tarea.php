<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tareas';

    protected $fillable = ['fecha_apertura', 'fecha_cierre', 'activo', 'observaciones'];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'fecha_apertura' => 'datetime',
            'fecha_cierre' => 'datetime',
        ];
    }
}
