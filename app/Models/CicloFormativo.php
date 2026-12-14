<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CicloFormativo extends Model
{
    protected $table = 'ciclos_formativos';

    protected $fillable = [
        'codigo_familia',
        'grado',
        'codigo',
        'nombre',
        'descripcion',
        'familia_profesional_id',
    ];
}
