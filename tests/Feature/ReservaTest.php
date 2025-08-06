<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Reserva;
use App\Models\Actividad;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservaConfirmada;

class ReservaTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Usar la conexión eucatigre para tests
        config(['database.default' => 'eucatigre']);
        
        // Fake mail para evitar envío real de emails en tests
        Mail::fake();
    }

    /** @test */
    public function puede_crear_una_reserva_valida()
    {
        // Crear una actividad de prueba
        $actividad = Actividad::factory()->create([
            'precio_adulto' => 10000,
            'estado' => true
        ]);

        $datosReserva = [
            'nombre' => 'Juan Test',
            'email' => 'juan@test.com',
            'telefono' => '+54 11 1234-5678',
            'dni' => '12345678',
            'direccion' => 'Test Address 123',
            'fecha_actividad' => now()->addDays(3)->format('Y-m-d'),
            'hora_actividad' => '10:00',
            'metodo_pago' => 'efectivo',
            'comentarios' => 'Test comment',
            'actividades' => [
                ['id' => $actividad->id, 'cantidad' => 2]
            ]
        ];

        $response = $this->postJson('/api/reservas', $datosReserva);

        $response->assertStatus(201)
                ->assertJson([
                    'message' => 'Reserva creada exitosamente'
                ]);

        // Verificar que la reserva se creó en la base de datos
        $this->assertDatabaseHas('reservas', [
            'nombre' => 'Juan Test',
            'email' => 'juan@test.com',
            'total' => 20000 // 10000 * 2
        ]);

        // Verificar que se envió el email
        Mail::assertSent(ReservaConfirmada::class);
    }

    /** @test */
    public function no_puede_crear_reserva_sin_datos_requeridos()
    {
        $response = $this->postJson('/api/reservas', []);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'error',
                    'messages'
                ]);
    }

    /** @test */
    public function no_puede_crear_reserva_con_fecha_pasada()
    {
        $actividad = Actividad::factory()->create();

        $datosReserva = [
            'nombre' => 'Juan Test',
            'email' => 'juan@test.com',
            'telefono' => '+54 11 1234-5678',
            'fecha_actividad' => now()->subDay()->format('Y-m-d'),
            'metodo_pago' => 'efectivo',
            'actividades' => [
                ['id' => $actividad->id, 'cantidad' => 1]
            ]
        ];

        $response = $this->postJson('/api/reservas', $datosReserva);

        $response->assertStatus(422);
    }

    /** @test */
    public function puede_verificar_disponibilidad()
    {
        $actividad = Actividad::factory()->create([
            'capacidad_maxima' => 10
        ]);

        $datosDisponibilidad = [
            'fecha_actividad' => now()->addDays(5)->format('Y-m-d'),
            'actividades' => [
                ['id' => $actividad->id, 'cantidad' => 3]
            ]
        ];

        $response = $this->postJson('/api/reservas/verificar-disponibilidad', $datosDisponibilidad);

        $response->assertStatus(200)
                ->assertJson([
                    'disponible' => true
                ])
                ->assertJsonStructure([
                    'fecha',
                    'disponible',
                    'actividades' => [
                        '*' => [
                            'actividad_id',
                            'nombre',
                            'cantidad_solicitada',
                            'disponible',
                            'espacios_libres'
                        ]
                    ]
                ]);
    }

    /** @test */
    public function puede_obtener_estadisticas()
    {
        // Crear algunas reservas de prueba
        Reserva::factory()->count(3)->create();

        $response = $this->getJson('/api/reservas/estadisticas/general');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'total_reservas',
                    'reservas_hoy',
                    'reservas_pendientes',
                    'reservas_confirmadas',
                    'pagos_pendientes',
                    'ingresos_mes',
                    'actividades_populares'
                ]);
    }

    /** @test */
    public function puede_cambiar_estado_de_reserva()
    {
        $reserva = Reserva::factory()->create(['estado' => 'pendiente']);

        $response = $this->patchJson("/api/reservas/{$reserva->id}/estado", [
            'estado' => 'confirmada'
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('reservas', [
            'id' => $reserva->id,
            'estado' => 'confirmada'
        ]);
    }

    /** @test */
    public function puede_obtener_reservas_por_fecha()
    {
        $fecha = now()->addDays(2)->format('Y-m-d');
        
        // Crear reserva para esa fecha
        Reserva::factory()->create(['fecha_actividad' => $fecha]);
        
        // Crear reserva para otra fecha
        Reserva::factory()->create(['fecha_actividad' => now()->addDays(5)->format('Y-m-d')]);

        $response = $this->getJson("/api/reservas/fecha/{$fecha}");

        $response->assertStatus(200)
                ->assertJsonCount(1) // Solo debe retornar 1 reserva
                ->assertJsonStructure([
                    '*' => [
                        'id',
                        'nombre',
                        'fecha_actividad',
                        'estado',
                        'actividades'
                    ]
                ]);
    }
}