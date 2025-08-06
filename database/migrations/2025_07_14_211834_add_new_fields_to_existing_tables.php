<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add new fields to reservas table
        Schema::connection('eucatigre')->table('reservas', function (Blueprint $table) {
            if (!Schema::connection('eucatigre')->hasColumn('reservas', 'dni')) {
                $table->string('dni', 20)->nullable()->after('telefono');
            }
            if (!Schema::connection('eucatigre')->hasColumn('reservas', 'direccion')) {
                $table->string('direccion')->nullable()->after('dni');
            }
            if (!Schema::connection('eucatigre')->hasColumn('reservas', 'fecha_actividad')) {
                $table->date('fecha_actividad')->nullable()->after('fecha');
            }
            if (!Schema::connection('eucatigre')->hasColumn('reservas', 'hora_actividad')) {
                $table->time('hora_actividad')->nullable()->after('fecha_actividad');
            }
            if (!Schema::connection('eucatigre')->hasColumn('reservas', 'metodo_pago')) {
                $table->enum('metodo_pago', ['efectivo', 'transferencia', 'mercadopago'])->default('efectivo')->after('tipoPago');
            }
            if (!Schema::connection('eucatigre')->hasColumn('reservas', 'estado_reserva')) {
                $table->enum('estado_reserva', ['pendiente', 'confirmada', 'en_curso', 'completada', 'cancelada'])->default('pendiente')->after('estado');
            }
            if (!Schema::connection('eucatigre')->hasColumn('reservas', 'estado_pago')) {
                $table->enum('estado_pago', ['pendiente', 'pagado'])->default('pendiente')->after('estado_reserva');
            }
            if (!Schema::connection('eucatigre')->hasColumn('reservas', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->default(0)->after('total');
            }
            if (!Schema::connection('eucatigre')->hasColumn('reservas', 'payment_id')) {
                $table->string('payment_id')->nullable()->after('subtotal');
            }
        });

        // Add new fields to reservas_actividades table (without renaming for now)
        if (!Schema::connection('eucatigre')->hasColumn('reservas_actividades', 'precio_unitario')) {
            DB::connection('eucatigre')->statement('ALTER TABLE reservas_actividades ADD COLUMN precio_unitario DECIMAL(10,2) DEFAULT 0 AFTER precio');
        }
        if (!Schema::connection('eucatigre')->hasColumn('reservas_actividades', 'subtotal')) {
            DB::connection('eucatigre')->statement('ALTER TABLE reservas_actividades ADD COLUMN subtotal DECIMAL(10,2) DEFAULT 0 AFTER precio_unitario');
        }
        
        // Add alias columns for compatibility (we'll use these in the model)
        if (!Schema::connection('eucatigre')->hasColumn('reservas_actividades', 'reserva_id')) {
            DB::connection('eucatigre')->statement('ALTER TABLE reservas_actividades ADD COLUMN reserva_id BIGINT(10) AS (idReserva) STORED');
        }
        if (!Schema::connection('eucatigre')->hasColumn('reservas_actividades', 'actividad_id')) {
            DB::connection('eucatigre')->statement('ALTER TABLE reservas_actividades ADD COLUMN actividad_id BIGINT(10) AS (idActividad) STORED');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('eucatigre')->table('reservas', function (Blueprint $table) {
            $table->dropColumn([
                'dni', 'direccion', 'fecha_actividad', 'hora_actividad', 
                'metodo_pago', 'estado_reserva', 'estado_pago', 'subtotal', 'payment_id'
            ]);
        });

        DB::connection('eucatigre')->statement('ALTER TABLE reservas_actividades DROP COLUMN precio_unitario');
        DB::connection('eucatigre')->statement('ALTER TABLE reservas_actividades DROP COLUMN subtotal');
        DB::connection('eucatigre')->statement('ALTER TABLE reservas_actividades DROP COLUMN reserva_id');
        DB::connection('eucatigre')->statement('ALTER TABLE reservas_actividades DROP COLUMN actividad_id');
    }
};