<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Reserva;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reserva>
 */
class ReservaFactory extends Factory
{
    protected $model = Reserva::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'telefono' => $this->faker->phoneNumber(),
            'dni' => $this->faker->randomNumber(8, true),
            'direccion' => $this->faker->address(),
            'fecha_actividad' => $this->faker->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'hora_actividad' => $this->faker->time('H:i'),
            'metodo_pago' => $this->faker->randomElement(['efectivo', 'transferencia', 'mercadopago']),
            'estado' => $this->faker->randomElement(['pendiente', 'confirmada', 'en_curso', 'completada']),
            'subtotal' => $this->faker->numberBetween(10000, 100000),
            'total' => $this->faker->numberBetween(10000, 100000),
            'estado_pago' => $this->faker->randomElement(['pendiente', 'pagado']),
            'payment_id' => $this->faker->optional()->bothify('MP_######'),
            'comentarios' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * State for pending reservations.
     */
    public function pendiente()
    {
        return $this->state(function (array $attributes) {
            return [
                'estado' => 'pendiente',
                'estado_pago' => 'pendiente',
            ];
        });
    }

    /**
     * State for confirmed reservations.
     */
    public function confirmada()
    {
        return $this->state(function (array $attributes) {
            return [
                'estado' => 'confirmada',
                'estado_pago' => 'pagado',
                'payment_id' => 'MP_' . $this->faker->randomNumber(6, true),
            ];
        });
    }

    /**
     * State for completed reservations.
     */
    public function completada()
    {
        return $this->state(function (array $attributes) {
            return [
                'estado' => 'completada',
                'estado_pago' => 'pagado',
                'fecha_actividad' => $this->faker->dateTimeBetween('-30 days', '-1 day')->format('Y-m-d'),
                'payment_id' => 'MP_' . $this->faker->randomNumber(6, true),
            ];
        });
    }
}