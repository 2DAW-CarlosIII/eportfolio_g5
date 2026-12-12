<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        User::factory()->create([
            'name' => 'Ana López', 'nombre' => 'Ana', 'apellidos' => 'López',
            'email' => 'ana.lopez@eportfolio.test', 'password' => 'ana-secreta',
        ]);
        User::factory(3)->create();                
    }
}
