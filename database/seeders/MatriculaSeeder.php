<?php

namespace Database\Seeders;

use App\Models\CicloFormativo;
use App\Models\ModuloFormativo;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MatriculaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ciclo = CicloFormativo::where('codigo', 'DAPW3')->value('id');

        $segundoCurso = ModuloFormativo::where('ciclo_formativo_id', $ciclo)
            ->where('curso_escolar', 'SEGUNDO')->pluck('id');

        $primerCurso = ModuloFormativo::where('ciclo_formativo_id', $ciclo)
            ->where('curso_escolar', 'PRIMERO')->pluck('id');

        User::find(1)->modulosMatriculados()->attach($segundoCurso);

        $usuarios = User::whereIn('id', [2, 3, 4])->get();

        foreach ($usuarios as $usuario) {
            $usuario->modulosMatriculados()->attach($primerCurso);
        }
    }
}
