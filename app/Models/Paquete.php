<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Paquete extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla en la base de datos
     */
    protected $table = 'paquetes';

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
        'precio',
        'entradas_incluidas',
        'orden',
        'tipo',
        'imagen',
        'estado',
        'dificultad',
        'altura_minima',
        'altura_maxima',
    ];

    /**
     * Los atributos que deben ser casteados
     */
    protected $casts = [
        'estado' => 'boolean',
        'precio' => 'float',
        'entradas_incluidas' => 'integer',
        'orden' => 'integer',
        'tipo' => 'integer',
        'altura_minima' => 'integer',
        'altura_maxima' => 'integer',
    ];

    /**
     * Scopes para consultas comunes
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', true);
    }

    public function scopeOrdenados($query)
    {
        return $query->orderBy('orden', 'asc');
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorDificultad($query, $dificultad)
    {
        return $query->where('dificultad', $dificultad);
    }

    /**
     * Accessor para obtener la URL completa de la imagen
     */
    public function getImagenUrlAttribute()
    {
        return $this->imagen ? asset('images/actividades/' . $this->imagen) : asset('images/actividades/placeholder.svg');
    }

    /**
     * Obtener el color de la dificultad
     */
    public function getDificultadColorAttribute()
    {
        $colores = [
            'facil' => 'green',
            'moderada' => 'yellow',
            'dificil' => 'orange',
            'extrema' => 'red'
        ];

        return $colores[$this->dificultad] ?? 'gray';
    }

    /**
     * Obtener el texto formateado de la dificultad
     */
    public function getDificultadTextoAttribute()
    {
        $textos = [
            'facil' => 'Fácil',
            'moderada' => 'Moderada',
            'dificil' => 'Difícil',
            'extrema' => 'Extrema'
        ];

        return $textos[$this->dificultad] ?? 'No especificada';
    }

    /**
     * Obtener el rango de altura formateado
     */
    public function getRangoAlturaAttribute()
    {
        if (!$this->altura_minima && !$this->altura_maxima) {
            return null;
        }

        if ($this->altura_minima && $this->altura_maxima) {
            return "{$this->altura_minima} - {$this->altura_maxima} cm";
        }

        if ($this->altura_minima) {
            return "Mín. {$this->altura_minima} cm";
        }

        return "Máx. {$this->altura_maxima} cm";
    }

    /**
     * Relación con reservas
     */
    public function reservas(): BelongsToMany
    {
        return $this->belongsToMany(Reserva::class, 'reserva_paquetes')
            ->withPivot(['cantidad', 'precio_unitario', 'subtotal'])
            ->withTimestamps();
    }
}
