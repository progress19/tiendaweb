<x-mail::message>
# 🎉 ¡Reserva Confirmada!

¡Hola **{{ $reserva->nombre }}**!

Tu reserva en **EucaTigre** ha sido confirmada exitosamente. ¡Estamos emocionados de recibirte para vivir una aventura inolvidable!

## 📋 Detalles de tu Reserva

**Número de Reserva:** #{{ $reserva->id }}  
**Fecha:** {{ $reserva->fecha_actividad->format('d/m/Y') }}  
**Hora:** {{ $reserva->hora_actividad ? $reserva->hora_actividad->format('H:i') . ' hs' : 'A confirmar' }}  
**Estado:** {{ $reserva->getEstadoFormateado() }}  

## 🎯 Actividades Reservadas

@foreach($actividades as $actividad)
<x-mail::panel>
**{{ $actividad->nombre }}**  
Cantidad: {{ $actividad->pivot->cantidad }} {{ $actividad->pivot->cantidad == 1 ? 'entrada' : 'entradas' }}  
Precio unitario: ${{ number_format($actividad->pivot->precio_unitario, 0, ',', '.') }}  
Subtotal: **${{ number_format($actividad->pivot->subtotal, 0, ',', '.') }}**
</x-mail::panel>
@endforeach

## 💰 Resumen de Pago

**Total:** **${{ number_format($total, 0, ',', '.') }}**  
**Método de pago:** {{ $reserva->getMetodoPagoFormateado() }}  
**Estado del pago:** {{ $reserva->getEstadoPagoFormateado() }}

@if($reserva->estado_pago === 'pendiente')
<x-mail::panel>
⚠️ **Recordatorio de Pago**  
Tu reserva está confirmada, pero el pago aún está pendiente. 
@if($reserva->metodo_pago === 'efectivo')
Podrás abonar en efectivo al momento de tu llegada.
@elseif($reserva->metodo_pago === 'transferencia')
Te contactaremos pronto con los datos para realizar la transferencia.
@endif
</x-mail::panel>
@endif

## 📍 Información Importante

- **Dirección:** [Ubicación del parque EucaTigre]
- **Llegada:** Te recomendamos llegar 15 minutos antes de tu horario reservado
- **Contacto:** Si necesitas modificar tu reserva, contáctanos lo antes posible

@if($reserva->comentarios)
## 💬 Tus Comentarios
> {{ $reserva->comentarios }}
@endif

<x-mail::button :url="config('app.url')" color="success">
Ver mi Reserva Online
</x-mail::button>

¡Nos vemos pronto para vivir una aventura increíble! 🌿🐅

Gracias por elegir **EucaTigre**,  
El equipo de EucaTigre

---
*Si tienes alguna pregunta, no dudes en contactarnos. Este email fue enviado automáticamente para la reserva #{{ $reserva->id }}.*
</x-mail::message>