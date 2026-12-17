<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ModuloFormativo extends Model
{
    protected $table = 'modulos_formativos';
    
    protected $fillable = [
        'codigo_ciclo',
        'nombre',
        'codigo',
        'horas_totales',
        'curso_escolar',
        'centro',
        'descripcion',
        'ciclo_formativo_id',
    ];

    public function estudiantes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'matriculas', 'modulo_formativo_id', 'estudiante_id')->withTimestamps();
    }
}
