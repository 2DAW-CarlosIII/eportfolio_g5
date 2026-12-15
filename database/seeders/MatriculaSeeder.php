<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MatriculaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ciclosFormativosIds = CicloFormativo::pluck('id', 'codigo')->toArray();
        $modulosFormativosIds = ModuloFormativo::pluck('id')->toArray(); 

        //Buscar los módulos formatios que tengan el código de ciclo 'DAPW3'
        // para ello utiliza el método modulosFormativos() del modelo CicloFormativo si existe el método
        // En caso contrario, utiliza una consulta sobre CiclosFormativos y ModulosFormativos para obtener los módulos formativos que tengan el código de ciclo 'DAPW3'
        if (method_exists(CicloFormativo::class, 'modulosFormativos')) {
            $modulosFormativosDAPW3 = CicloFormativo::where('codigo', 'DAPW3')->first()->modulosFormativos()->pluck('id')->toArray();
        } else {
            $modulosFormativosDAPW3 = ModuloFormativo::whereIn('ciclo_formativo_id', function ($query) {
                $query->select('id')
                    ->from('ciclos_formativos')
                    ->where('codigo', 'DAPW3');
            })->pluck('id')->toArray();
        }
        User::where('email', 'ana.lopez@marcapersonalfp.test')->first()->modulosMatriculados()->where('curso_escolar', 'SEGUNDO')->attach($modulosFormativosDAPW3);

        User::modulosMatriculados()->where('curso_escolar', 'SEGUNDO')->attach($modulosFormativosDAPW3);   
        
        
    }
}
