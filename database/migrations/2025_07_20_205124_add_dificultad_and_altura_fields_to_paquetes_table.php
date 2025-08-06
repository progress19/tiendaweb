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
        Schema::connection('eucatigre')->table('paquetes', function (Blueprint $table) {
            $table->enum('dificultad', ['facil', 'moderada', 'dificil', 'extrema'])
                  ->nullable()
                  ->after('imagen')
                  ->comment('Nivel de dificultad de la actividad');
            
            $table->integer('altura_minima')
                  ->nullable()
                  ->after('dificultad')
                  ->comment('Altura mínima requerida en centímetros');
            
            $table->integer('altura_maxima')
                  ->nullable()
                  ->after('altura_minima')
                  ->comment('Altura máxima permitida en centímetros');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('eucatigre')->table('paquetes', function (Blueprint $table) {
            $table->dropColumn(['dificultad', 'altura_minima', 'altura_maxima']);
        });
    }
};
