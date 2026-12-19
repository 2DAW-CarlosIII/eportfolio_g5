<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ciclos_formativos', function (Blueprint $table) {
            $table->foreign('familia_profesional_id')->references('id')->on('familias_profesionales')->onDelete('cascade');


            // Línea extra porque cuando Laravel ejecuta esta migración que agrega una columna, recrea la tabla ciclos formativos entera copiando sus columnas
            // y al reconstruirla SQLite (osea los tests) pierde la restricción CHECK del enum grado y lo convierte en un varchar
            $table->enum('grado', ['basico', 'medio', 'superior'])->change();// entonces vuelvo a declarar el enum con ->change()
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ciclos_formativos', function (Blueprint $table) {
            $table->dropForeign(['familia_profesional_id']);
        });
    }
};
