<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamiliaProfesional extends Model
{
    protected $fillable = ['nombre', 'codigo', 'descripcion'];

    protected $table = 'familias_profesionales';

}
