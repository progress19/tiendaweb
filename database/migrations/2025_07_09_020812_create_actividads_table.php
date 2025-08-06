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
        Schema::connection('eucatigre')->create('actividades', function (Blueprint $table) {
            $table->id();
            
            // Información básica
            $table->string('nombre', 200);
            $table->text('descripcion');
            $table->enum('dificultad', ['facil', 'moderada', 'dificil', 'extrema'])->nullable();
            $table->integer('orden')->nullable()->default(0);
            $table->string('duracion', 50)->nullable(); // ej: "2 horas", "medio día"
            
            // Imagen única (sin galería)
            $table->string('imagen', 250)->nullable();
            
            // Precios (en centavos para evitar problemas de precisión)
            $table->integer('precio_adulto')->nullable()->default(0);
            $table->integer('precio_menor')->nullable()->default(0);
            $table->integer('precio_tercera_edad')->nullable()->default(0);
            $table->integer('descuento')->nullable()->default(0); // porcentaje de descuento
            
            // Estado
            $table->boolean('estado')->default(true);
            
            // Campos adicionales
            $table->integer('capacidad_maxima')->nullable();
            $table->string('ubicacion')->nullable();
            $table->text('requisitos')->nullable();
            $table->text('incluye')->nullable();
            $table->text('no_incluye')->nullable();
            $table->text('recomendaciones')->nullable();
            $table->enum('temporada', ['todo_el_año', 'verano', 'invierno', 'primavera', 'otoño'])->default('todo_el_año');
            $table->time('hora_inicio')->nullable();
            $table->time('hora_fin')->nullable();
            
            $table->timestamps();
            
            // Índices
            $table->index(['estado', 'orden']);
            $table->index('dificultad');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('eucatigre')->dropIfExists('actividades');
    }
};
