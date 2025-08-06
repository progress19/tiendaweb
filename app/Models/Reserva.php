<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Reserva extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla en la base de datos
     */
    protected $table = 'reservas';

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
        'email',
        'telefono',
        'dni',
        'direccion',
        'fecha_actividad',
        'hora_actividad',
        'metodo_pago',
        'estado',
        'subtotal',
        'total',
        'estado_pago',
        'payment_id',
        'preference_id',
        'payment_data',
        'comentarios',
    ];

    /**
     * Los atributos que deben ser casteados
     */
    protected $casts = [
        'fecha_actividad' => 'date',
        'hora_actividad' => 'datetime:H:i',
        'subtotal' => 'integer',
        'total' => 'integer',
        'payment_data' => 'array',
    ];

    /**
     * Scopes para consultas comunes
     */
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopePorFecha($query, $fecha)
    {
        return $query->where('fecha_actividad', $fecha);
    }

    public function scopePagadas($query)
    {
        return $query->where('estado_pago', 'pagado');
    }

    public function scopePendientesPago($query)
    {
        return $query->where('estado_pago', 'pendiente');
    }

    /**
     * Relaciones
     */
    public function actividades(): BelongsToMany
    {
        return $this->belongsToMany(Actividad::class, 'reserva_actividades')
            ->withPivot(['cantidad', 'precio_unitario', 'subtotal'])
            ->withTimestamps();
    }

    /**
     * Método para verificar si la reserva está pagada
     */
    public function estaPagada(): bool
    {
        return $this->estado_pago === 'pagado';
    }

    /**
     * Método para verificar si la reserva está confirmada
     */
    public function estaConfirmada(): bool
    {
        return $this->estado === 'confirmada';
    }

    /**
     * Método para verificar si la reserva puede ser cancelada
     */
    public function puedeSerCancelada(): bool
    {
        return in_array($this->estado, ['pendiente', 'confirmada']);
    }

    /**
     * Método para obtener el estado formateado
     */
    public function getEstadoFormateado(): string
    {
        return match($this->estado) {
            'pendiente' => 'Pendiente',
            'confirmada' => 'Confirmada',
            'en_curso' => 'En Curso',
            'completada' => 'Completada',
            'cancelada' => 'Cancelada',
            default => ucfirst($this->estado ?? 'No especificado'),
        };
    }

    /**
     * Método para obtener el estado de pago formateado
     */
    public function getEstadoPagoFormateado(): string
    {
        return match($this->estado_pago) {
            'pendiente' => 'Pendiente',
            'pagado' => 'Pagado',
            'reembolsado' => 'Reembolsado',
            default => ucfirst($this->estado_pago ?? 'No especificado'),
        };
    }

    /**
     * Método para obtener el método de pago formateado
     */
    public function getMetodoPagoFormateado(): string
    {
        return match($this->metodo_pago) {
            'efectivo' => 'Efectivo (al momento de la actividad)',
            'transferencia' => 'Transferencia Bancaria',
            'mercadopago' => 'Mercado Pago',
            default => ucfirst($this->metodo_pago ?? 'No especificado'),
        };
    }

    /**
     * Método para calcular el total de la reserva
     */
    public function calcularTotal(): int
    {
        $total = 0;
        foreach ($this->actividades as $actividad) {
            $total += $actividad->pivot->subtotal;
        }
        return $total;
    }

    /**
     * Método para actualizar el total de la reserva
     */
    public function actualizarTotal(): bool
    {
        $this->total = $this->calcularTotal();
        $this->subtotal = $this->total; // Por ahora sin impuestos adicionales
        return $this->save();
    }

    /**
     * Método para confirmar la reserva
     */
    public function confirmar(): bool
    {
        if ($this->estado === 'pendiente') {
            $this->estado = 'confirmada';
            return $this->save();
        }
        return false;
    }

    /**
     * Método para cancelar la reserva
     */
    public function cancelar(): bool
    {
        if ($this->puedeSerCancelada()) {
            $this->estado = 'cancelada';
            return $this->save();
        }
        return false;
    }
}
