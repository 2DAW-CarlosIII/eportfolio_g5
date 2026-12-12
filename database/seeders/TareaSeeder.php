<?php

namespace Database\Seeders;

use App\Models\Tarea;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;


class TareaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Tarea::truncate();
        Schema::enableForeignKeyConstraints();

        foreach ($this->tareas as $tarea) {
            Tarea::create($tarea);
        }
    }

    private array $tareas = [
    ['fecha_apertura' => '2026-11-02 08:00:00', 'fecha_cierre' => '2026-11-09 23:59:00', 'activo' => false,
     'observaciones' => 'Instalación de Laravel y desarrollo colaborativo con GitHub'],
    ['fecha_apertura' => '2026-11-05 08:00:00', 'fecha_cierre' => '2026-11-12 23:59:00', 'activo' => false,
    'observaciones' => 'Configuración del proyecto'],
    ['fecha_apertura' => '2026-11-09 08:00:00', 'fecha_cierre' => '2026-11-16 23:59:00', 'activo' => true,
    'observaciones' => 'Rutas'],
    ];
}
