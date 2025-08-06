<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Config;
use Illuminate\Http\Request;

class ActividadController extends Controller
{
    /**
     * Mostrar lista de actividades activas
     */
    public function index()
    {
        $actividades = Actividad::activas()
            ->ordenadas()
            ->get();

        return response()->json($actividades);
    }

    /**
     * Mostrar una actividad específica
     */
    public function show($id)
    {
        $actividad = Actividad::where('id', $id)
            ->where('estado', 1)
            ->firstOrFail();

        return response()->json($actividad);
    }

    /**
     * Obtener actividades por dificultad
     */
    public function porDificultad($dificultad)
    {
        $actividades = Actividad::activas()
            ->porDificultad($dificultad)
            ->ordenadas()
            ->get();

        return response()->json($actividades);
    }

    /**
     * Vista para mostrar actividades en el frontend
     */
    public function vista()
    {
        return view('actividades.index');
    }

    /**
     * Obtener texto de checkout desde configuración
     */
    public function getTextoCheckout(Request $request)
    {
        $language = $request->get('lang', 'es');
        $textoCheckout = Config::getTextoCheckout($language);

        return response()->json([
            'textoCheckout' => $textoCheckout
        ]);
    }
}
