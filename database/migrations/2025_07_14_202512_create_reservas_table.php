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
        Schema::connection('eucatigre')->create('reservas', function (Blueprint $table) {
            $table->id();
            
            // Información del cliente
            $table->string('nombre');
            $table->string('email');
            $table->string('telefono');
            $table->string('dni')->nullable();
            $table->string('direccion')->nullable();
            
            // Información de la reserva
            $table->date('fecha_actividad');
            $table->time('hora_actividad')->nullable();
            $table->enum('metodo_pago', ['efectivo', 'transferencia', 'mercadopago'])->default('efectivo');
            
            // Estado de la reserva
            $table->enum('estado', ['pendiente', 'confirmada', 'en_curso', 'completada', 'cancelada'])->default('pendiente');
            
            // Totales
            $table->integer('subtotal')->default(0); // en centavos
            $table->integer('total')->default(0); // en centavos
            
            // Información de pago
            $table->enum('estado_pago', ['pendiente', 'pagado', 'reembolsado'])->default('pendiente');
            $table->string('payment_id')->nullable(); // ID de Mercado Pago
            $table->string('preference_id')->nullable(); // ID de preferencia de MP
            $table->json('payment_data')->nullable(); // Datos adicionales del pago
            
            // Comentarios adicionales
            $table->text('comentarios')->nullable();
            
            $table->timestamps();
            
            // Índices
            $table->index(['fecha_actividad', 'estado']);
            $table->index('email');
            $table->index('estado_pago');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('eucatigre')->dropIfExists('reservas');
    }
};
