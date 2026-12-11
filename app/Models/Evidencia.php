<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evidencia extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'archivo',
        'tarea_id',
    ];
}
