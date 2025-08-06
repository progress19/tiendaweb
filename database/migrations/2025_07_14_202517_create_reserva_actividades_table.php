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
        Schema::connection('eucatigre')->create('reserva_actividades', function (Blueprint $table) {
            $table->id();
            
            // Relaciones
            $table->foreignId('reserva_id')->constrained('reservas')->onDelete('cascade');
            $table->foreignId('actividad_id')->constrained('actividades')->onDelete('cascade');
            
            // Detalles de la actividad en la reserva
            $table->integer('cantidad')->default(1);
            $table->integer('precio_unitario')->default(0); // en centavos - precio al momento de la reserva
            $table->integer('subtotal')->default(0); // cantidad * precio_unitario
            
            $table->timestamps();
            
            // Índices
            $table->unique(['reserva_id', 'actividad_id']);
            $table->index('actividad_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('eucatigre')->dropIfExists('reserva_actividades');
    }
};
