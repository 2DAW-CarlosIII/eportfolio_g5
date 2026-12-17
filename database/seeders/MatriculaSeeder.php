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
        $cicloId = CicloFormativo::where('codigo', 'DAPW3')->first()->id;
        $segundoDAPW3 = ModuloFormativo::where('ciclo_formativo_id', $cicloId)->where('curso_escolar', 'SEGUNDO')->pluck('id');
        $primeroDAPW3 = ModuloFormativo::where('ciclo_formativo_id', $cicloId)->where('curso_escolar', 'PRIMERO')->pluck('id');

        User::where('id', 1)->first()->modulosMatriculados()->attach($segundoDAPW3);
        User::where('id', 2)->first()->modulosMatriculados()->attach($primeroDAPW3);
        User::where('id', 3)->first()->modulosMatriculados()->attach($primeroDAPW3);
        User::where('id', 4)->first()->modulosMatriculados()->attach($primeroDAPW3);
    }
}
