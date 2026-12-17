<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CicloFormativo;
use App\Models\ModuloFormativo;
use App\Models\User;

class MatriculaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ciclosFormativosIds = CicloFormativo::where('codigo', 'DAPW3')->value('id');
        
        $modulosFormativosDAPW3PrimerCurso = ModuloFormativo::where('ciclo_formativo_id', $ciclosFormativosIds)->where('curso_escolar', 'PRIMERO')->pluck('id');
        
        $modulosFormativosDAPW3SegundoCurso = ModuloFormativo::where('ciclo_formativo_id', $ciclosFormativosIds)->where('curso_escolar', 'SEGUNDO')->pluck('id');

        User::where('id', 1)->first()->modulosMatriculados()->attach($modulosFormativosDAPW3SegundoCurso);
        User::where('id', 2)->first()->modulosMatriculados()->attach($modulosFormativosDAPW3PrimerCurso);
        User::where('id', 3)->first()->modulosMatriculados()->attach($modulosFormativosDAPW3PrimerCurso);
        User::where('id', 4)->first()->modulosMatriculados()->attach($modulosFormativosDAPW3PrimerCurso);
        
    }
}
