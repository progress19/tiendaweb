<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reserva;
use App\Models\Actividad;
use Illuminate\Support\Facades\DB;

class ReservaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Datos de prueba para reservas
        $reservasDePrueba = [
            [
                'nombre' => 'Juan Pérez',
                'email' => 'juan.perez@email.com',
                'telefono' => '+54 11 1234-5678',
                'dni' => '12345678',
                'direccion' => 'Av. Corrientes 1234, CABA',
                'fecha_actividad' => now()->addDays(3)->format('Y-m-d'),
                'hora_actividad' => '10:00',
                'metodo_pago' => 'mercadopago',
                'estado' => 'confirmada',
                'estado_pago' => 'pagado',
                'payment_id' => 'MP_' . rand(100000, 999999),
                'comentarios' => 'Primera vez que visitamos el parque. ¡Muy emocionados!',
                'actividades' => [
                    ['id' => 34, 'cantidad' => 2], // Pase general
                    ['id' => 30, 'cantidad' => 1]  // Torre Vértigo
                ]
            ],
            [
                'nombre' => 'María González',
                'email' => 'maria.gonzalez@email.com',
                'telefono' => '+54 11 9876-5432',
                'dni' => '87654321',
                'direccion' => 'Belgrano 567, San Isidro',
                'fecha_actividad' => now()->addDays(5)->format('Y-m-d'),
                'hora_actividad' => '14:00',
                'metodo_pago' => 'transferencia',
                'estado' => 'pendiente',
                'estado_pago' => 'pendiente',
                'comentarios' => 'Cumpleaños de mi hijo de 8 años',
                'actividades' => [
                    ['id' => 41, 'cantidad' => 1] // PROMO FAMILIAR
                ]
            ],
            [
                'nombre' => 'Carlos Rodríguez',
                'email' => 'carlos.rodriguez@email.com',
                'telefono' => '+54 11 5555-1234',
                'dni' => '11223344',
                'direccion' => 'Mitre 890, Tigre',
                'fecha_actividad' => now()->addDays(1)->format('Y-m-d'),
                'hora_actividad' => '16:00',
                'metodo_pago' => 'efectivo',
                'estado' => 'confirmada',
                'estado_pago' => 'pendiente',
                'comentarios' => null,
                'actividades' => [
                    ['id' => 40, 'cantidad' => 1] // PROMO DUO
                ]
            ],
            [
                'nombre' => 'Ana Martínez',
                'email' => 'ana.martinez@email.com',
                'telefono' => '+54 11 7777-8888',
                'dni' => '55667788',
                'direccion' => 'Sarmiento 123, Vicente López',
                'fecha_actividad' => now()->subDays(2)->format('Y-m-d'),
                'hora_actividad' => '11:00',
                'metodo_pago' => 'mercadopago',
                'estado' => 'completada',
                'estado_pago' => 'pagado',
                'payment_id' => 'MP_' . rand(100000, 999999),
                'comentarios' => 'Experiencia increíble, volveremos pronto',
                'actividades' => [
                    ['id' => 35, 'cantidad' => 2], // Pase Euca Mini
                    ['id' => 34, 'cantidad' => 1]  // Pase general
                ]
            ]
        ];

        DB::connection('eucatigre')->transaction(function () use ($reservasDePrueba) {
            foreach ($reservasDePrueba as $reservaData) {
                $actividades = $reservaData['actividades'];
                unset($reservaData['actividades']);

                // Crear la reserva
                $reserva = Reserva::create($reservaData);

                $subtotal = 0;

                // Agregar actividades a la reserva
                foreach ($actividades as $actividadData) {
                    $actividad = Actividad::find($actividadData['id']);
                    if ($actividad) {
                        $precio_unitario = $actividad->precio_adulto;
                        $subtotal_actividad = $precio_unitario * $actividadData['cantidad'];

                        $reserva->actividades()->attach($actividad->id, [
                            'cantidad' => $actividadData['cantidad'],
                            'precio_unitario' => $precio_unitario,
                            'subtotal' => $subtotal_actividad
                        ]);

                        $subtotal += $subtotal_actividad;
                    }
                }

                // Actualizar totales
                $reserva->update([
                    'subtotal' => $subtotal,
                    'total' => $subtotal
                ]);
            }
        });

        $this->command->info('✅ Reservas de prueba creadas exitosamente');
        $this->command->info('📊 Total de reservas: ' . Reserva::count());
    }
}