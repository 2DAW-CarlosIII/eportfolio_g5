<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tareas';

    protected $fillable = ['fecha_apertura', 'fecha_cierre', 'activo', 'observaciones'];
}
