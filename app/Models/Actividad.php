<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Actividad extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla en la base de datos
     */
    protected $table = 'actividades';

    /**
     * La conexión de base de datos a utilizar
     */
    protected $connection = 'eucatigre';

    /**
     * La clave primaria de la tabla
     */
    protected $primaryKey = 'id';

    /**
     * Los atributos que son asignables en masa
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'dificultad',
        'orden',
        'duracion',
        'imagen',
        'precio_adulto',
        'precio_menor',
        'precio_tercera_edad',
        'descuento',
        'estado',
        'capacidad_maxima',
        'ubicacion',
        'requisitos',
        'incluye',
        'no_incluye',
        'recomendaciones',
        'temporada',
        'hora_inicio',
        'hora_fin',
    ];

    /**
     * Los atributos que deben ser casteados
     */
    protected $casts = [
        'estado' => 'boolean',
        'precio_adulto' => 'integer',
        'precio_menor' => 'integer', 
        'precio_tercera_edad' => 'integer',
        'descuento' => 'integer',
        'orden' => 'integer',
        'capacidad_maxima' => 'integer',
        'hora_inicio' => 'datetime:H:i',
        'hora_fin' => 'datetime:H:i',
    ];

    /**
     * Scopes para consultas comunes
     */
    public function scopeActivas($query)
    {
        return $query->where('estado', true);
    }

    public function scopeOrdenadas($query)
    {
        return $query->orderBy('orden', 'asc');
    }

    public function scopePorDificultad($query, $dificultad)
    {
        return $query->where('dificultad', $dificultad);
    }

    /**
     * Accessor para obtener el precio con descuento
     */
    public function getPrecioConDescuento($tipo = 'adulto')
    {
        $precio = match($tipo) {
            'menor' => $this->precio_menor,
            'tercera_edad' => $this->precio_tercera_edad,
            default => $this->precio_adulto,
        };
        
        if ($this->descuento > 0) {
            return $precio - ($precio * $this->descuento / 100);
        }
        
        return $precio;
    }

    /**
     * Accessor para obtener la URL completa de la imagen
     */
    public function getImagenUrlAttribute()
    {
        return $this->imagen ? asset('images/actividades/' . $this->imagen) : asset('images/actividades/placeholder.jpg');
    }

    /**
     * Método para verificar si tiene descuento activo
     */
    public function tieneDescuento(): bool
    {
        return $this->descuento > 0;
    }

    /**
     * Método para obtener el nivel de dificultad formateado
     */
    public function getDificultadFormateada(): string
    {
        return match($this->dificultad) {
            'facil' => 'Fácil',
            'moderada' => 'Moderada',
            'dificil' => 'Difícil',
            'extrema' => 'Extrema',
            default => ucfirst($this->dificultad ?? 'No especificada'),
        };
    }

    /**
     * Relación con reservas
     */
    public function reservas(): BelongsToMany
    {
        return $this->belongsToMany(Reserva::class, 'reserva_actividades')
            ->withPivot(['cantidad', 'precio_unitario', 'subtotal'])
            ->withTimestamps();
    }
}
