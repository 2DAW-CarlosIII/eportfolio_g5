<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\FamiliaProfesional;
use App\Models\ModuloFormativo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function familia(){
        return $this->belongsTo(FamiliaProfesional::class, 'familia_profesional_id');
    }

    public function modulos(){
        return $this-> hasMany(ModuloFormativo::class, 'ciclo_formativo_id');
    }
}
