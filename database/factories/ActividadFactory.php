<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Actividad;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Actividad>
 */
class ActividadFactory extends Factory
{
    protected $model = Actividad::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->sentence(3),
            'descripcion' => $this->faker->paragraph(),
            'dificultad' => $this->faker->randomElement(['facil', 'moderada', 'dificil', 'extrema']),
            'orden' => $this->faker->numberBetween(1, 10),
            'duracion' => $this->faker->numberBetween(30, 180),
            'imagen' => $this->faker->slug() . '.jpg',
            'precio_adulto' => $this->faker->numberBetween(5000, 50000),
            'precio_menor' => $this->faker->numberBetween(3000, 30000),
            'precio_tercera_edad' => $this->faker->numberBetween(4000, 40000),
            'descuento' => $this->faker->optional(0.3)->numberBetween(5, 25),
            'estado' => $this->faker->boolean(80), // 80% true
            'capacidad_maxima' => $this->faker->numberBetween(10, 50),
            'ubicacion' => $this->faker->address(),
            'requisitos' => $this->faker->optional()->sentence(),
            'incluye' => $this->faker->optional()->sentence(),
            'no_incluye' => $this->faker->optional()->sentence(),
            'recomendaciones' => $this->faker->optional()->sentence(),
            'temporada' => $this->faker->randomElement(['todo_el_año', 'verano', 'invierno']),
            'hora_inicio' => $this->faker->time('H:i'),
            'hora_fin' => $this->faker->time('H:i'),
        ];
    }

    /**
     * State for active activities.
     */
    public function activa()
    {
        return $this->state(function (array $attributes) {
            return [
                'estado' => true,
            ];
        });
    }

    /**
     * State for inactive activities.
     */
    public function inactiva()
    {
        return $this->state(function (array $attributes) {
            return [
                'estado' => false,
            ];
        });
    }

    /**
     * State for activities with discount.
     */
    public function conDescuento()
    {
        return $this->state(function (array $attributes) {
            return [
                'descuento' => $this->faker->numberBetween(10, 30),
            ];
        });
    }
}