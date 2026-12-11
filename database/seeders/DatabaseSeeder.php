<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tarea;
use App\Models\Evidencia;
use App\Models\FamiliaProfesional;
use App\Models\CicloFormativo;
use App\Models\ModuloFormativo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       
        $this->call([
            UserSeeder::class,
            TareaSeeder::class,
            EvidenciaSeeder::class,
            FamiliaProfesionalSeeder::class,
            CicloFormativoSeeder::class,
            ModuloFormativoSeeder::class,
        ]);
    }
}
