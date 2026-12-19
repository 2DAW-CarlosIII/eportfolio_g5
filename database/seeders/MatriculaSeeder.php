<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ModuloFormativo;
use App\Models\User;
use App\Models\CicloFormativo;

class MatriculaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cicloId = CicloFormativo::where('codigo', 'DAPW3')->value('id');
        $segundoDAPW3 = ModuloFormativo::where('ciclo_formativo_id', $cicloId)->where('curso_escolar', 'SEGUNDO')->pluck('id');
        $primeroDAPW3 = ModuloFormativo::where('ciclo_formativo_id', $cicloId)->where('curso_escolar', 'PRIMERO')->pluck('id');

        User::find(1)->modulosMatriculados()->attach($segundoDAPW3);
        User::find(2)->modulosMatriculados()->attach($primeroDAPW3);
        User::find(3)->modulosMatriculados()->attach($primeroDAPW3);
        User::find(4)->modulosMatriculados()->attach($primeroDAPW3);
    }
}
