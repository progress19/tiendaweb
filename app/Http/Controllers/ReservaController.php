<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Actividad;
use App\Mail\ReservaConfirmada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ReservaController extends Controller
{
    /**
     * Crear una nueva reserva
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'required|string|max:20',
            'dni' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'fecha_actividad' => 'required|date|after_or_equal:today',
            'hora_actividad' => 'nullable|date_format:H:i',
            'metodo_pago' => 'required|in:efectivo,transferencia,mercadopago',
            'actividades' => 'required|array|min:1',
            'actividades.*.id' => 'required|exists:actividades,id',
            'actividades.*.cantidad' => 'required|integer|min:1',
            'comentarios' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos inválidos',
                'messages' => $validator->errors()
            ], 422);
        }

        try {
            DB::connection('eucatigre')->beginTransaction();

            // Crear la reserva
            $reserva = Reserva::create([
                'nombre' => $request->nombre,
                'email' => $request->email,
                'telefono' => $request->telefono,
                'dni' => $request->dni,
                'direccion' => $request->direccion,
                'fecha_actividad' => $request->fecha_actividad,
                'hora_actividad' => $request->hora_actividad,
                'metodo_pago' => $request->metodo_pago,
                'comentarios' => $request->comentarios,
                'estado' => 'pendiente',
                'estado_pago' => 'pendiente'
            ]);

            $subtotal = 0;

            // Agregar actividades a la reserva
            foreach ($request->actividades as $actividadData) {
                $actividad = Actividad::findOrFail($actividadData['id']);
                
                $precio_unitario = $actividad->precio_adulto; // Por defecto precio adulto
                $subtotal_actividad = $precio_unitario * $actividadData['cantidad'];

                // Asociar actividad con la reserva
                $reserva->actividades()->attach($actividad->id, [
                    'cantidad' => $actividadData['cantidad'],
                    'precio_unitario' => $precio_unitario,
                    'subtotal' => $subtotal_actividad
                ]);
                
                $subtotal += $subtotal_actividad;
            }

            // Actualizar totales de la reserva
            $reserva->update([
                'subtotal' => $subtotal,
                'total' => $subtotal
            ]);

            DB::connection('eucatigre')->commit();

            // Cargar actividades para la respuesta
            $reserva->load('actividades');

            // Enviar email de confirmación
            try {
                Mail::to($reserva->email)->send(new ReservaConfirmada($reserva));
            } catch (\Exception $e) {
                // Log error pero no fallar la creación de la reserva
                \Log::error('Error enviando email de confirmación: ' . $e->getMessage());
            }

            return response()->json([
                'message' => 'Reserva creada exitosamente',
                'reserva' => $reserva
            ], 201);

        } catch (\Exception $e) {
            DB::connection('eucatigre')->rollBack();
            
            return response()->json([
                'error' => 'Error al crear la reserva',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Mostrar una reserva específica
     */
    public function show($id)
    {
        $reserva = Reserva::with('actividades')->findOrFail($id);
        
        return response()->json($reserva);
    }

    /**
     * Actualizar estado de una reserva
     */
    public function updateEstado(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'estado' => 'required|in:pendiente,confirmada,en_curso,completada,cancelada'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Estado inválido',
                'messages' => $validator->errors()
            ], 422);
        }

        $reserva = Reserva::findOrFail($id);
        
        if ($request->estado === 'cancelada') {
            if (!$reserva->cancelar()) {
                return response()->json([
                    'error' => 'No se puede cancelar esta reserva'
                ], 400);
            }
        } else {
            $reserva->estado = $request->estado;
            $reserva->save();
        }

        return response()->json([
            'message' => 'Estado actualizado exitosamente',
            'reserva' => $reserva
        ]);
    }

    /**
     * Confirmar pago de una reserva
     */
    public function confirmarPago(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'payment_id' => 'required|string',
            'payment_data' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos de pago inválidos',
                'messages' => $validator->errors()
            ], 422);
        }

        $reserva = Reserva::findOrFail($id);
        
        $reserva->update([
            'estado_pago' => 'pagado',
            'payment_id' => $request->payment_id,
            'payment_data' => $request->payment_data,
            'estado' => 'confirmada' // Auto-confirmar cuando se paga
        ]);

        return response()->json([
            'message' => 'Pago confirmado exitosamente',
            'reserva' => $reserva
        ]);
    }

    /**
     * Listar reservas con filtros
     */
    public function index(Request $request)
    {
        $query = Reserva::with('actividades');

        // Filtros opcionales
        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('estado_pago')) {
            $query->where('estado_pago', $request->estado_pago);
        }

        if ($request->has('fecha_desde')) {
            $query->where('fecha_actividad', '>=', $request->fecha_desde);
        }

        if ($request->has('fecha_hasta')) {
            $query->where('fecha_actividad', '<=', $request->fecha_hasta);
        }

        if ($request->has('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        $reservas = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json($reservas);
    }

    /**
     * Verificar disponibilidad para una fecha específica
     */
    public function verificarDisponibilidad(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fecha_actividad' => 'required|date|after_or_equal:today',
            'actividades' => 'required|array',
            'actividades.*.id' => 'required|exists:actividades,id',
            'actividades.*.cantidad' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos inválidos',
                'messages' => $validator->errors()
            ], 422);
        }

        $disponibilidad = [];
        $fecha = $request->fecha_actividad;
        
        foreach ($request->actividades as $actividadData) {
            $actividad = Actividad::findOrFail($actividadData['id']);
            
            // Obtener reservas confirmadas para esa fecha y actividad
            $reservasExistentes = Reserva::where('fecha_actividad', $fecha)
                ->whereIn('estado', ['confirmada', 'en_curso'])
                ->whereHas('actividades', function($query) use ($actividad) {
                    $query->where('actividad_id', $actividad->id);
                })
                ->with('actividades')
                ->get();

            // Calcular cantidad total reservada
            $cantidadReservada = 0;
            foreach ($reservasExistentes as $reserva) {
                foreach ($reserva->actividades as $act) {
                    if ($act->id == $actividad->id) {
                        $cantidadReservada += $act->pivot->cantidad;
                    }
                }
            }

            // Verificar capacidad (si está definida)
            $capacidadMaxima = $actividad->capacidad_maxima ?? 999; // Default alto si no está definida
            $disponible = ($cantidadReservada + $actividadData['cantidad']) <= $capacidadMaxima;
            
            $disponibilidad[] = [
                'actividad_id' => $actividad->id,
                'nombre' => $actividad->nombre,
                'cantidad_solicitada' => $actividadData['cantidad'],
                'cantidad_reservada' => $cantidadReservada,
                'capacidad_maxima' => $capacidadMaxima,
                'disponible' => $disponible,
                'espacios_libres' => max(0, $capacidadMaxima - $cantidadReservada)
            ];
        }

        $todasDisponibles = collect($disponibilidad)->every('disponible');

        return response()->json([
            'fecha' => $fecha,
            'disponible' => $todasDisponibles,
            'actividades' => $disponibilidad
        ]);
    }

    /**
     * Obtener reservas para una fecha específica
     */
    public function reservasPorFecha($fecha)
    {
        $reservas = Reserva::where('fecha_actividad', $fecha)
            ->with('actividades')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($reservas);
    }

    /**
     * Obtener estadísticas de reservas
     */
    public function estadisticas()
    {
        $hoy = now()->format('Y-m-d');
        
        $stats = [
            'total_reservas' => Reserva::count(),
            'reservas_hoy' => Reserva::where('fecha_actividad', $hoy)->count(),
            'reservas_pendientes' => Reserva::where('estado', 'pendiente')->count(),
            'reservas_confirmadas' => Reserva::where('estado', 'confirmada')->count(),
            'pagos_pendientes' => Reserva::where('estado_pago', 'pendiente')->count(),
            'ingresos_mes' => Reserva::where('estado_pago', 'pagado')
                ->whereMonth('created_at', now()->month)
                ->sum('total'),
            'actividades_populares' => $this->getActividadesPopulares()
        ];

        return response()->json($stats);
    }

    /**
     * Obtener actividades más populares
     */
    private function getActividadesPopulares()
    {
        return DB::connection('eucatigre')
            ->table('reservas_actividades')
            ->join('actividades', 'reservas_actividades.actividad_id', '=', 'actividades.id')
            ->join('reservas', 'reservas_actividades.reserva_id', '=', 'reservas.id')
            ->where('reservas.estado', '!=', 0) // 0 = cancelada in old system
            ->select('actividades.id', 'actividades.nombre', 
                DB::raw('SUM(reservas_actividades.cantidad) as total_reservas'))
            ->groupBy('actividades.id', 'actividades.nombre')
            ->orderBy('total_reservas', 'desc')
            ->limit(5)
            ->get();
    }

    /**
     * Map new payment method to old tipoPago values
     */
    private function mapMetodoPagoToTipoPago($metodo_pago): int
    {
        $map = [
            'efectivo' => 1,
            'transferencia' => 2,
            'mercadopago' => 3
        ];
        
        return $map[$metodo_pago] ?? 1;
    }
}